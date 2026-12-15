@extends('layouts.app')

@section('title', 'Operations Overview')
@section('page_title', 'Executive & NOC Overview')

@section('content')
@php
    $currency = $revenue_stats['currency_symbol'] ?? '₦';
    $sevenDayTrend = $revenue_stats['seven_day_trend'] ?? [];
    $commercial = $commercial_stats ?? [
        'unused_vouchers' => 0,
        'active_vouchers' => 0,
        'active_resellers' => 0,
        'pending_resellers' => 0,
    ];
    $branches = $branches_overview ?? collect();
    $paymentsList = $recent_payments ?? collect();
    $hasNetworkWarning = ($network_stats['offline_devices'] ?? 0) > 0 || ($network_stats['warning_devices'] ?? 0) > 0;
@endphp

<div class="space-y-6">

    <!-- Executive Command Strip -->
    <div class="bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-5 sm:p-6 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="space-y-1.5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $hasNetworkWarning ? 'bg-amber-500/10 text-amber-700 dark:text-amber-400 border border-amber-500/20' : 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border border-emerald-500/20' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $hasNetworkWarning ? 'bg-amber-500 animate-pulse' : 'bg-emerald-500' }}"></span>
                        <span>{{ $hasNetworkWarning ? 'NOC Degraded Alert' : 'Core Network & AAA Nominal' }}</span>
                    </span>
                    <span class="text-xs text-slate-400 dark:text-slate-500">&bull;</span>
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400 font-mono tabular-nums">
                        {{ now()->format('D, d M Y · H:i T') }}
                    </span>
                </div>
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                    {{ Auth::user()->organization?->name ?? 'Enterprise ISP Operations' }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                    Real-time subscriber lifecycle, automated billing collections, and FreeRADIUS / MikroTik telemetry.
                </p>
            </div>

            <!-- Action Toolbar -->
            <div class="flex flex-wrap items-center gap-2">
                @can('customers.create')
                <a href="{{ route('customers.create') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-brand-600 hover:bg-brand-500 text-white font-semibold text-xs shadow-xs transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    <span>New Subscriber</span>
                </a>
                @endcan

                @can('invoices.create')
                <a href="{{ route('invoices.create') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700/80 text-slate-700 dark:text-slate-200 font-semibold text-xs border border-slate-200 dark:border-slate-700 transition-colors">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Create Invoice</span>
                </a>
                @endcan

                @can('packages.create')
                <a href="{{ route('packages.create') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700/80 text-slate-700 dark:text-slate-200 font-semibold text-xs border border-slate-200 dark:border-slate-700 transition-colors">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>New Plan</span>
                </a>
                @endcan

                @can('network.devices.create')
                <a href="{{ route('network-devices.create') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700/80 text-slate-700 dark:text-slate-200 font-semibold text-xs border border-slate-200 dark:border-slate-700 transition-colors">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                    <span>Add Device</span>
                </a>
                @endcan
            </div>
        </div>
    </div>

    <!-- 4 Core Enterprise KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        <!-- 1. Total Subscribers -->
        <div class="bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-5 shadow-xs flex flex-col justify-between space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Subscribers</div>
                    <div class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-white tabular-nums">
                        {{ number_format($customer_stats['total']) }}
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 tabular-nums">
                        +{{ $customer_stats['new'] }} (30d)
                    </span>
                    <div class="w-9 h-9 rounded-xl bg-brand-500/10 text-brand-600 dark:text-brand-400 flex items-center justify-center">
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-2 pt-3 border-t border-slate-100 dark:border-slate-800/80 text-xs">
                <div>
                    <span class="text-[10px] font-medium text-slate-400 uppercase block">Active</span>
                    <span class="font-semibold text-emerald-600 dark:text-emerald-400 tabular-nums">{{ number_format($customer_stats['active']) }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-medium text-slate-400 uppercase block">Suspended</span>
                    <span class="font-semibold text-amber-600 dark:text-amber-400 tabular-nums">{{ number_format($customer_stats['suspended']) }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-medium text-slate-400 uppercase block">Expired</span>
                    <span class="font-semibold text-rose-600 dark:text-rose-400 tabular-nums">{{ number_format($customer_stats['expired']) }}</span>
                </div>
            </div>
        </div>

        <!-- 2. Monthly Revenue (MTD) -->
        <div class="bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-5 shadow-xs flex flex-col justify-between space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Revenue (MTD)</div>
                    <div class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-white tabular-nums">
                        {{ $currency }}{{ number_format((float) $revenue_stats['this_month'], 2) }}
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 tabular-nums">
                        {{ $revenue_stats['paid_invoices_count'] }} Paid
                    </span>
                    <div class="w-9 h-9 rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-3 border-t border-slate-100 dark:border-slate-800/80 text-xs">
                <div>
                    <span class="text-[10px] font-medium text-slate-400 uppercase block">Today's Inflow</span>
                    <span class="font-semibold text-slate-800 dark:text-slate-200 tabular-nums">{{ $currency }}{{ number_format((float) $revenue_stats['today'], 2) }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-medium text-slate-400 uppercase block">Receivables</span>
                    <span class="font-semibold text-rose-600 dark:text-rose-400 tabular-nums">{{ $currency }}{{ number_format((float) $revenue_stats['outstanding'], 2) }}</span>
                </div>
            </div>
        </div>

        <!-- 3. Active Subscriptions & Plans -->
        <div class="bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-5 shadow-xs flex flex-col justify-between space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Active Subscriptions</div>
                    <div class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-white tabular-nums">
                        {{ number_format($subscription_stats['active']) }}
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-indigo-500/10 text-indigo-700 dark:text-indigo-400 tabular-nums">
                        {{ $packages_count }} Plans
                    </span>
                    <div class="w-9 h-9 rounded-xl bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-2 pt-3 border-t border-slate-100 dark:border-slate-800/80 text-xs">
                <div>
                    <span class="text-[10px] font-medium text-slate-400 uppercase block">Expiring 7d</span>
                    <span class="font-semibold text-amber-600 dark:text-amber-400 tabular-nums">{{ number_format($subscription_stats['expiring_soon']) }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-medium text-slate-400 uppercase block">Suspended</span>
                    <span class="font-semibold text-slate-700 dark:text-slate-300 tabular-nums">{{ number_format($subscription_stats['suspended']) }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-medium text-slate-400 uppercase block">PIN Stock</span>
                    <span class="font-semibold text-brand-600 dark:text-brand-400 tabular-nums">{{ number_format($commercial['unused_vouchers']) }}</span>
                </div>
            </div>
        </div>

        <!-- 4. NOC & FreeRADIUS Health -->
        <div class="bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-5 shadow-xs flex flex-col justify-between space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Online Infrastructure</div>
                    <div class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-white tabular-nums">
                        {{ $network_stats['online_devices'] }}
                        <span class="text-sm font-medium text-slate-400">/ {{ $network_stats['total_devices'] }}</span>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-semibold bg-cyan-500/10 text-cyan-700 dark:text-cyan-400 tabular-nums">
                        <span class="w-1.5 h-1.5 rounded-full bg-cyan-500"></span>
                        {{ number_format($network_stats['active_sessions']) }} Online
                    </span>
                    <div class="w-9 h-9 rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 flex items-center justify-center">
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-3 border-t border-slate-100 dark:border-slate-800/80 text-xs">
                <div>
                    <span class="text-[10px] font-medium text-slate-400 uppercase block">Today's Traffic</span>
                    <span class="font-semibold font-mono text-slate-800 dark:text-slate-200 tabular-nums">{{ $network_stats['today_traffic_formatted'] ?? '0 B' }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-medium text-slate-400 uppercase block">Telemetry</span>
                    <span class="font-medium truncate block {{ $hasNetworkWarning ? 'text-amber-600 dark:text-amber-400' : 'text-emerald-600 dark:text-emerald-400' }}">
                        {{ $network_stats['network_alerts'] }}
                    </span>
                </div>
            </div>
        </div>

    </div>

    <!-- Analytics & Infrastructure Row -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

        <!-- 7-Day Collections & Commercial Pulse (8 cols) -->
        <div class="lg:col-span-8 bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-5 sm:p-6 shadow-xs flex flex-col justify-between space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">7-Day Settlement Velocity</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Cleared subscriber & reseller collections across gateways and manual receipts</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 block">7-Day Volume</span>
                        <span class="text-sm font-bold text-slate-900 dark:text-white font-mono tabular-nums">
                            {{ $currency }}{{ number_format((float) ($revenue_stats['seven_day_total'] ?? 0), 2) }}
                        </span>
                    </div>
                    @can('payments.view')
                    <a href="{{ route('payments.index') }}" class="px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                        Ledger &rarr;
                    </a>
                    @endcan
                </div>
            </div>

            <!-- Bar Chart -->
            <div class="pt-4 pb-1">
                <div class="grid grid-cols-7 gap-2.5 sm:gap-4 items-end h-36 px-1">
                    @foreach($sevenDayTrend as $point)
                        <div class="group flex flex-col items-center justify-end h-full gap-2">
                            <div class="opacity-0 group-hover:opacity-100 transition-opacity text-[10px] font-mono font-semibold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 px-1.5 py-0.5 rounded whitespace-nowrap tabular-nums">
                                {{ $currency }}{{ number_format((float) $point['amount'], 0) }}
                            </div>
                            <div class="w-full max-w-[42px] bg-slate-100 dark:bg-slate-800/80 rounded-lg h-24 flex items-end overflow-hidden p-0.5">
                                <div
                                    class="w-full rounded-md transition-all duration-300 {{ $point['amount'] > 0 ? 'bg-brand-600 dark:bg-brand-500 group-hover:bg-brand-500' : 'bg-slate-200 dark:bg-slate-700/60' }}"
                                    style="height: {{ $point['height_pct'] }}%"
                                    title="{{ $point['full_label'] }}: {{ $currency }}{{ number_format((float) $point['amount'], 2) }}"
                                ></div>
                            </div>
                            <div class="text-center">
                                <span class="block text-[11px] font-semibold text-slate-600 dark:text-slate-300">{{ $point['label'] }}</span>
                                <span class="hidden sm:block text-[10px] text-slate-400 tabular-nums">{{ $point['full_label'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Commercial Sub-Strip -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-4 border-t border-slate-100 dark:border-slate-800/80">
                <div class="p-3 rounded-xl bg-slate-50/80 dark:bg-slate-800/40 border border-slate-100 dark:border-slate-800">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 block">Open Invoices</span>
                    <span class="mt-0.5 text-sm font-bold text-slate-900 dark:text-white tabular-nums">{{ number_format($revenue_stats['open_invoices_count'] ?? 0) }}</span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50/80 dark:bg-slate-800/40 border border-slate-100 dark:border-slate-800">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 block">Active Vouchers</span>
                    <span class="mt-0.5 text-sm font-bold text-emerald-600 dark:text-emerald-400 tabular-nums">{{ number_format($commercial['active_vouchers']) }}</span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50/80 dark:bg-slate-800/40 border border-slate-100 dark:border-slate-800">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 block">Approved Agents</span>
                    <span class="mt-0.5 text-sm font-bold text-slate-900 dark:text-white tabular-nums">{{ number_format($commercial['active_resellers']) }}</span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50/80 dark:bg-slate-800/40 border border-slate-100 dark:border-slate-800">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 block">NAS Routers</span>
                    <span class="mt-0.5 text-sm font-bold text-cyan-600 dark:text-cyan-400 tabular-nums">{{ number_format($network_stats['total_nas'] ?? 0) }}</span>
                </div>
            </div>
        </div>

        <!-- Regional Branches & POP Telemetry (4 cols) -->
        <div class="lg:col-span-4 bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-5 sm:p-6 shadow-xs flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Regional POPs & Branches</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Subscriber & node distribution</p>
                </div>
                @can('branches.view')
                <a href="{{ route('branches.index') }}" class="text-xs font-semibold text-brand-600 dark:text-brand-400 hover:underline">
                    Manage
                </a>
                @endcan
            </div>

            <div class="space-y-2.5 flex-1">
                @forelse($branches as $branch)
                    <div class="p-3 rounded-xl bg-slate-50/80 dark:bg-slate-800/40 border border-slate-100 dark:border-slate-800/80 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full flex-shrink-0 {{ $branch->status === 'active' ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                <span class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate">{{ $branch->name }}</span>
                            </div>
                            <div class="text-[11px] text-slate-400 pl-4 truncate">
                                {{ $branch->code }}@if($branch->city) &bull; {{ $branch->city }}@endif
                            </div>
                        </div>
                        <div class="flex items-center gap-3 text-right flex-shrink-0">
                            <div>
                                <span class="block text-xs font-bold text-slate-800 dark:text-slate-200 tabular-nums">{{ number_format($branch->customers_count) }}</span>
                                <span class="block text-[10px] text-slate-400">Subs</span>
                            </div>
                            <div class="pl-2.5 border-l border-slate-200 dark:border-slate-700">
                                <span class="block text-xs font-bold text-slate-800 dark:text-slate-200 tabular-nums">{{ number_format($branch->network_devices_count) }}</span>
                                <span class="block text-[10px] text-slate-400">Nodes</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center space-y-2">
                        <p class="text-xs font-medium text-slate-400">No regional branches configured yet.</p>
                        @can('branches.create')
                        <a href="{{ route('branches.create') }}" class="inline-flex items-center text-xs font-semibold text-brand-600 dark:text-brand-400 hover:underline">
                            + Add First Regional Branch
                        </a>
                        @endcan
                    </div>
                @endforelse
            </div>

            @can('radius.view')
            <div class="pt-3 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between text-xs">
                <span class="text-slate-500 dark:text-slate-400">FreeRADIUS AAA Console</span>
                <a href="{{ route('radius.index') }}" class="font-semibold text-brand-600 dark:text-brand-400 hover:underline">
                    Inspect Live Sessions &rarr;
                </a>
            </div>
            @endcan
        </div>

    </div>

    <!-- Bottom Operations Grid: Recent Settlements & Immutable Audit Trail -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

        <!-- Recent Cleared Settlements (6 cols) -->
        <div class="lg:col-span-6 bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden flex flex-col">
            <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Recent Cleared Payments</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Latest verified gateway & manual receipts</p>
                </div>
                @can('payments.view')
                <a href="{{ route('payments.index') }}" class="text-xs font-semibold text-brand-600 dark:text-brand-400 hover:underline">
                    View All &rarr;
                </a>
                @endcan
            </div>

            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50/80 dark:bg-slate-800/50 border-b border-slate-100 dark:border-slate-800 text-[10px] uppercase tracking-wider font-semibold text-slate-400">
                        <tr>
                            <th class="px-5 py-2.5">Receipt</th>
                            <th class="px-5 py-2.5">Account</th>
                            <th class="px-5 py-2.5">Channel</th>
                            <th class="px-5 py-2.5 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                        @forelse($paymentsList as $pmt)
                            <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/30 transition-colors">
                                <td class="px-5 py-3 font-mono font-semibold text-brand-600 dark:text-brand-400 whitespace-nowrap">
                                    @can('payments.view')
                                        <a href="{{ route('payments.show', $pmt) }}" class="hover:underline">{{ $pmt->payment_number }}</a>
                                    @else
                                        <span>{{ $pmt->payment_number }}</span>
                                    @endcan
                                    <span class="block text-[10px] font-sans font-normal text-slate-400">{{ $pmt->paid_at?->diffForHumans() }}</span>
                                </td>
                                <td class="px-5 py-3">
                                    @if($pmt->customer)
                                        @can('customers.view')
                                            <a href="{{ route('customers.show', $pmt->customer) }}" class="font-semibold text-slate-800 dark:text-slate-200 hover:underline block truncate max-w-[170px]">
                                                {{ $pmt->customer->full_name }}
                                            </a>
                                        @else
                                            <span class="font-semibold text-slate-800 dark:text-slate-200 block truncate max-w-[170px]">
                                                {{ $pmt->customer->full_name }}
                                            </span>
                                        @endcan
                                        <span class="text-[10px] font-mono text-slate-400">{{ $pmt->customer->account_number }}</span>
                                    @elseif($pmt->reseller)
                                        <span class="font-semibold text-slate-800 dark:text-slate-200 block truncate max-w-[170px]">{{ $pmt->reseller->business_name }}</span>
                                        <span class="text-[10px] text-indigo-500 font-medium">Reseller Wallet</span>
                                    @else
                                        <span class="font-semibold text-slate-700 dark:text-slate-300 block">Self-Service Guest</span>
                                        <span class="text-[10px] text-slate-400">Hotspot Voucher</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex px-2 py-0.5 rounded-md text-[10px] font-semibold capitalize {{ $pmt->method_badge_class }}">
                                        {{ str_replace('_', ' ', $pmt->payment_method) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right font-mono font-bold text-emerald-600 dark:text-emerald-400 tabular-nums whitespace-nowrap">
                                    {{ $currency }}{{ number_format((float) $pmt->amount, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-xs text-slate-400">
                                    No payment transactions recorded yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Immutable Audit Trail Stream (6 cols) -->
        <div class="lg:col-span-6 bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden flex flex-col">
            <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Immutable Audit Stream</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Append-only security & administrative activity log</p>
                </div>
                @can('audit_logs.view')
                <a href="{{ route('audit-logs.index') }}" class="text-xs font-semibold text-brand-600 dark:text-brand-400 hover:underline">
                    Full Audit Log &rarr;
                </a>
                @endcan
            </div>

            <div class="divide-y divide-slate-100 dark:divide-slate-800/80 px-5 flex-1">
                @forelse($recent_activities as $log)
                    <div class="py-3 flex items-start justify-between gap-3 text-xs">
                        <div class="flex items-start gap-3 min-w-0">
                            <span class="mt-0.5 inline-flex items-center justify-center px-2 py-0.5 rounded-md font-mono text-[10px] font-bold uppercase flex-shrink-0
                                @if($log->action === 'created') bg-emerald-500/10 text-emerald-700 dark:text-emerald-400
                                @elseif($log->action === 'updated') bg-blue-500/10 text-blue-700 dark:text-blue-400
                                @elseif($log->action === 'deleted') bg-rose-500/10 text-rose-700 dark:text-rose-400
                                @elseif($log->action === 'login') bg-indigo-500/10 text-indigo-700 dark:text-indigo-400
                                @else bg-slate-500/10 text-slate-600 dark:text-slate-400 @endif
                            ">
                                {{ substr($log->action, 0, 4) }}
                            </span>
                            <div class="min-w-0">
                                <div class="font-medium text-slate-800 dark:text-slate-200 truncate">{{ $log->description }}</div>
                                <div class="text-[11px] text-slate-400 flex flex-wrap items-center gap-1.5 mt-0.5">
                                    <span class="font-medium text-slate-600 dark:text-slate-300">{{ $log->user_name }}</span>
                                    @if($log->ip_address)
                                        <span>&bull;</span>
                                        <span class="font-mono tabular-nums">{{ $log->ip_address }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <span class="text-[11px] text-slate-400 whitespace-nowrap flex-shrink-0 tabular-nums">
                            {{ $log->created_at->diffForHumans(null, true, true) }}
                        </span>
                    </div>
                @empty
                    <div class="py-10 text-center text-slate-400 text-xs">
                        No recent audit events recorded.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
