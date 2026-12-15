<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\HotspotVoucher;
use App\Models\Invoice;
use App\Models\NetworkDevice;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Radius\Nas;
use App\Models\Radius\RadAcct;
use App\Models\Reseller;
use App\Models\Setting;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardService
{
    /**
     * Gather real-time tenant-scoped operational, commercial, and AAA metrics.
     *
     * @return array<string, mixed>
     */
    public function getMetrics(): array
    {
        $todayStart = now()->startOfDay();
        $monthStart = now()->startOfMonth();

        // 1. Subscriber Lifecycle Stats
        $customerQuery = Customer::query();
        $totalCustomers = (clone $customerQuery)->count();
        $activeCustomers = (clone $customerQuery)->where('status', 'active')->count();
        $suspendedCustomers = (clone $customerQuery)->where('status', 'suspended')->count();
        $expiredCustomers = (clone $customerQuery)->where('status', 'expired')->count();
        $newCustomers = (clone $customerQuery)->where('created_at', '>=', now()->subDays(30))->count();

        // 2. Subscriptions & Plans
        $packagesCount = Package::count();
        $subscriptionQuery = Subscription::query();
        $activeSubscriptions = (clone $subscriptionQuery)->where('status', 'active')->count();
        $expiringSoonSubscriptions = (clone $subscriptionQuery)
            ->where('status', 'active')
            ->whereNotNull('expires_at')
            ->whereBetween('expires_at', [now(), now()->addDays(7)])
            ->count();
        $expiredSubscriptions = (clone $subscriptionQuery)->where('status', 'expired')->count();
        $suspendedSubscriptions = (clone $subscriptionQuery)->where('status', 'suspended')->count();

        $subscriptionStats = [
            'active' => $activeSubscriptions > 0 || Subscription::exists() ? $activeSubscriptions : $activeCustomers,
            'expiring_soon' => $expiringSoonSubscriptions,
            'expired' => $expiredSubscriptions,
            'suspended' => $suspendedSubscriptions,
        ];

        // 3. Revenue, Collections & 7-Day Trend
        $currencySymbol = (string) (Setting::get('currency_symbol', '₦') ?: '₦');
        $clearedStatuses = ['successful', 'completed'];

        $todayInflow = (float) Payment::whereIn('status', $clearedStatuses)
            ->where('paid_at', '>=', $todayStart)
            ->sum('amount');

        $monthInflow = (float) Payment::whereIn('status', $clearedStatuses)
            ->where('paid_at', '>=', $monthStart)
            ->sum('amount');

        $outstandingBalance = (float) Invoice::whereIn('status', ['unpaid', 'partially_paid', 'overdue'])
            ->sum(DB::raw('CASE WHEN total_amount > paid_amount THEN total_amount - paid_amount ELSE 0 END'));

        $paidInvoicesCount = Invoice::where('status', 'paid')
            ->where('paid_at', '>=', $monthStart)
            ->count();

        $openInvoicesCount = Invoice::whereIn('status', ['unpaid', 'partially_paid', 'overdue'])->count();

        // Build 7-day collection series
        $sevenDayStart = now()->subDays(6)->startOfDay();
        $recentClearedPayments = Payment::whereIn('status', $clearedStatuses)
            ->where('paid_at', '>=', $sevenDayStart)
            ->get(['amount', 'paid_at']);

        $dailyBuckets = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $key = $day->format('Y-m-d');
            $dailyBuckets[$key] = [
                'date' => $key,
                'label' => $day->format('D'),
                'full_label' => $day->format('M d'),
                'amount' => 0.0,
            ];
        }

        foreach ($recentClearedPayments as $pmt) {
            if ($pmt->paid_at) {
                $key = $pmt->paid_at->format('Y-m-d');
                if (isset($dailyBuckets[$key])) {
                    $dailyBuckets[$key]['amount'] += (float) $pmt->amount;
                }
            }
        }

        $maxDailyAmount = max(1.0, ...array_column($dailyBuckets, 'amount'));
        $sevenDayTrend = array_map(static function (array $item) use ($maxDailyAmount): array {
            $item['height_pct'] = $item['amount'] > 0
                ? max(10, (int) round(($item['amount'] / $maxDailyAmount) * 100))
                : 4;

            return $item;
        }, array_values($dailyBuckets));

        $revenueStats = [
            'today' => $todayInflow,
            'this_month' => $monthInflow,
            'outstanding' => $outstandingBalance,
            'paid_invoices_count' => $paidInvoicesCount,
            'open_invoices_count' => $openInvoicesCount,
            'currency_symbol' => $currencySymbol,
            'seven_day_trend' => $sevenDayTrend,
            'seven_day_total' => array_sum(array_column($sevenDayTrend, 'amount')),
        ];

        // 4. Network Infrastructure & FreeRADIUS AAA Health
        $deviceQuery = NetworkDevice::query();
        $totalDevices = (clone $deviceQuery)->count();
        $onlineDevices = (clone $deviceQuery)->where('status', 'online')->count();
        $offlineDevices = (clone $deviceQuery)->where('status', 'offline')->count();
        $warningDevices = (clone $deviceQuery)->where('status', 'warning')->count();

        $activeSessions = 0;
        $totalNas = 0;
        $todayTrafficFormatted = '0 B';

        if (Schema::hasTable('radacct')) {
            $activeSessions = RadAcct::whereNull('acctstoptime')->count();
            $todayOctets = (int) RadAcct::where(function ($q) use ($todayStart): void {
                $q->where('acctstarttime', '>=', $todayStart)
                    ->orWhere('acctupdatetime', '>=', $todayStart)
                    ->orWhereNull('acctstoptime');
            })->sum(DB::raw('COALESCE(acctinputoctets, 0) + COALESCE(acctoutputoctets, 0)'));
            $todayTrafficFormatted = RadAcct::formatBytes($todayOctets);
        }

        if (Schema::hasTable('nas')) {
            $totalNas = Nas::count();
        }

        $networkAlertMessage = 'All monitored links nominal';
        if ($offlineDevices > 0 && $warningDevices > 0) {
            $networkAlertMessage = "{$offlineDevices} offline, {$warningDevices} degraded";
        } elseif ($offlineDevices > 0) {
            $networkAlertMessage = "{$offlineDevices} device(s) unreachable";
        } elseif ($warningDevices > 0) {
            $networkAlertMessage = "{$warningDevices} device(s) reporting warnings";
        }

        $networkStats = [
            'online_devices' => $onlineDevices,
            'offline_devices' => $offlineDevices,
            'warning_devices' => $warningDevices,
            'total_devices' => $totalDevices,
            'active_sessions' => $activeSessions,
            'total_nas' => $totalNas,
            'today_traffic_formatted' => $todayTrafficFormatted,
            'network_alerts' => $networkAlertMessage,
        ];

        // 5. Hotspot Vouchers & Reseller Ecosystem
        $commercialStats = [
            'unused_vouchers' => Schema::hasTable('hotspot_vouchers')
                ? HotspotVoucher::where('status', 'unused')->count()
                : 0,
            'active_vouchers' => Schema::hasTable('hotspot_vouchers')
                ? HotspotVoucher::where('status', 'active')->count()
                : 0,
            'active_resellers' => Schema::hasTable('resellers')
                ? Reseller::where('status', 'approved')->count()
                : 0,
            'pending_resellers' => Schema::hasTable('resellers')
                ? Reseller::where('status', 'pending')->count()
                : 0,
        ];

        // 6. Regional Branches & POP Telemetry
        $branchesOverview = Branch::withCount(['customers', 'networkDevices'])
            ->orderBy('name')
            ->limit(6)
            ->get();

        // 7. Recent Cleared Payments & Audit Stream
        $recentPayments = Payment::with(['customer', 'reseller', 'invoice'])
            ->whereIn('status', $clearedStatuses)
            ->latest('paid_at')
            ->limit(6)
            ->get();

        $recentActivities = AuditLog::with('user')
            ->latest('created_at')
            ->limit(8)
            ->get();

        return [
            'customer_stats' => [
                'total' => $totalCustomers,
                'active' => $activeCustomers,
                'suspended' => $suspendedCustomers,
                'expired' => $expiredCustomers,
                'new' => $newCustomers,
            ],
            'subscription_stats' => $subscriptionStats,
            'revenue_stats' => $revenueStats,
            'network_stats' => $networkStats,
            'commercial_stats' => $commercialStats,
            'branches_overview' => $branchesOverview,
            'recent_payments' => $recentPayments,
            'packages_count' => $packagesCount,
            'recent_activities' => $recentActivities,
        ];
    }
}
