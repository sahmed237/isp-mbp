<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\NetworkDevice;
use App\Models\Organization;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Reseller;
use App\Models\Subscription;
use App\Models\User;
use App\Policies\AuditLogPolicy;
use App\Policies\BranchPolicy;
use App\Policies\CustomerPolicy;
use App\Policies\InvoicePolicy;
use App\Policies\NetworkDevicePolicy;
use App\Policies\OrganizationPolicy;
use App\Policies\PackagePolicy;
use App\Policies\PaymentPolicy;
use App\Policies\ResellerPolicy;
use App\Policies\RolePolicy;
use App\Policies\SubscriptionPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Models\Role;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Explicit policy mappings
        Gate::policy(Customer::class, CustomerPolicy::class);
        Gate::policy(Package::class, PackagePolicy::class);
        Gate::policy(NetworkDevice::class, NetworkDevicePolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Role::class, RolePolicy::class);
        Gate::policy(Organization::class, OrganizationPolicy::class);
        Gate::policy(Branch::class, BranchPolicy::class);
        Gate::policy(AuditLog::class, AuditLogPolicy::class);
        Gate::policy(Subscription::class, SubscriptionPolicy::class);
        Gate::policy(Invoice::class, InvoicePolicy::class);
        Gate::policy(Payment::class, PaymentPolicy::class);
        Gate::policy(Reseller::class, ResellerPolicy::class);

        // Super Admin bypass for general permission abilities
        Gate::before(function ($user, $ability) {
            if ($user && method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
                return true;
            }
        });

        // Share live NOC & operational indicators with Admin navigation & topbar
        View::composer(['layouts.navigation', 'layouts.topbar'], function ($view): void {
            $pendingResellersCount = 0;
            $alertDevices = collect();
            $recentAuditAlerts = collect();

            if (Auth::check()) {
                try {
                    $pendingResellersCount = Reseller::where('status', 'pending')->count();
                    $alertDevices = NetworkDevice::whereIn('status', ['warning', 'offline'])
                        ->latest('updated_at')
                        ->limit(3)
                        ->get();
                    $recentAuditAlerts = AuditLog::latest('created_at')
                        ->limit(4)
                        ->get();
                } catch (\Throwable) {
                    // Fallback gracefully if tables are unavailable during bootstrap
                }
            }

            $view->with([
                'navPendingResellersCount' => $pendingResellersCount,
                'topbarAlertDevices' => $alertDevices,
                'topbarRecentAudits' => $recentAuditAlerts,
            ]);
        });
    }
}
