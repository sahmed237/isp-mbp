@extends('layouts.app')

@section('title', 'Subscriptions')
@section('page_title', 'Subscriber Subscriptions')

@section('content')
<div class="space-y-5">

    <!-- Header & Stats Summary -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white tracking-tight">Service Subscriptions</h2>
                <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 tabular-nums">
                    {{ number_format($subscriptions->total()) }} Total
                </span>
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Manage recurring plan cycles, automated expirations, validity windows, and RADIUS service states.</p>
        </div>
        @can('customers.create')
        <div class="flex items-center gap-2.5">
            <a href="{{ route('customers.create') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-brand-600 hover:bg-brand-500 text-white font-semibold text-xs shadow-xs transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Provision Subscription</span>
            </a>
        </div>
        @endcan
    </div>

    <!-- Filters & Search Bar -->
    <div class="bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-3.5 shadow-xs">
        <form method="GET" action="{{ route('subscriptions.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="relative">
                <svg class="w-4 h-4 absolute left-3 top-2.5 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Sub #, customer, account..." class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80 rounded-xl text-xs text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            </div>

            <div>
                <select name="status" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80 rounded-xl text-xs text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <option value="">All Statuses</option>
                    <option value="active" {{ ($filters['status'] ?? '') === 'active' ? 'selected' : '' }}>Active (Authorized)</option>
                    <option value="pending" {{ ($filters['status'] ?? '') === 'pending' ? 'selected' : '' }}>Pending Payment</option>
                    <option value="suspended" {{ ($filters['status'] ?? '') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    <option value="expired" {{ ($filters['status'] ?? '') === 'expired' ? 'selected' : '' }}>Expired</option>
                    <option value="cancelled" {{ ($filters['status'] ?? '') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <div>
                <select name="package_id" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80 rounded-xl text-xs text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <option value="">All Service Plans</option>
                    @foreach($packages as $pkg)
                        <option value="{{ $pkg->id }}" {{ ($filters['package_id'] ?? '') == $pkg->id ? 'selected' : '' }}>{{ $pkg->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white dark:bg-brand-600 dark:hover:bg-brand-500 font-semibold text-xs transition-colors">
                    Apply
                </button>
                <a href="{{ route('subscriptions.index') }}" class="px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 text-xs font-medium transition-colors">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Subscriptions Table -->
    <div class="bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50/80 dark:bg-slate-800/50 border-b border-slate-200/80 dark:border-slate-800 text-[10px] uppercase tracking-wider font-semibold text-slate-400">
                    <tr>
                        <th class="px-5 py-3">Subscription</th>
                        <th class="px-5 py-3">Subscriber</th>
                        <th class="px-5 py-3">Bandwidth Plan</th>
                        <th class="px-5 py-3">Expiry & Countdown</th>
                        <th class="px-5 py-3 text-right">Rate / Cycle</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                    @forelse($subscriptions as $sub)
                    <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/30 transition-colors">
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <a href="{{ route('subscriptions.show', $sub) }}" class="font-mono font-semibold text-brand-600 dark:text-brand-400 hover:underline tabular-nums">
                                {{ $sub->subscription_number }}
                            </a>
                            <span class="block text-[10px] text-slate-400 tabular-nums">{{ $sub->created_at->format('d M Y') }}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <a href="{{ route('customers.show', $sub->customer) }}" class="font-semibold text-slate-900 dark:text-slate-100 hover:text-brand-600 dark:hover:text-brand-400">
                                {{ $sub->customer->full_name }}
                            </a>
                            <div class="flex items-center gap-1.5 text-[10px] text-slate-400 font-mono tabular-nums mt-0.5">
                                <span>{{ $sub->customer->account_number }}</span>
                                @if($sub->customer->radius_username)
                                <span>&bull;</span>
                                <span class="text-indigo-600 dark:text-indigo-400 font-medium">{{ $sub->customer->radius_username }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="font-semibold text-slate-800 dark:text-slate-200">{{ $sub->package->name }}</div>
                            <span class="inline-block mt-0.5 px-1.5 py-0.5 rounded text-[10px] font-mono font-medium bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 tabular-nums">
                                &darr; {{ $sub->package->formatted_download_speed }} / &uarr; {{ $sub->package->formatted_upload_speed }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            @if($sub->expires_at)
                                <div class="font-medium text-slate-800 dark:text-slate-200 tabular-nums">
                                    {{ $sub->expires_at->format('d M Y, H:i') }}
                                </div>
                                @if($sub->isActive())
                                    <span class="text-[10px] font-semibold {{ $sub->days_remaining <= 5 ? 'text-amber-600 dark:text-amber-400' : 'text-emerald-600 dark:text-emerald-400' }} tabular-nums">
                                        {{ $sub->days_remaining }}d remaining
                                    </span>
                                @else
                                    <span class="text-[10px] font-semibold text-rose-600 dark:text-rose-400">
                                        Expired {{ $sub->expires_at->diffForHumans() }}
                                    </span>
                                @endif
                            @else
                                <span class="text-slate-400">Awaiting activation</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <span class="font-mono font-bold text-slate-900 dark:text-slate-100 tabular-nums">₦{{ number_format((float) $sub->price, 2) }}</span>
                            <span class="block text-[10px] text-slate-400 capitalize">{{ $sub->billing_cycle }}</span>
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-semibold capitalize {{ $sub->status_badge_class }}">
                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                {{ $sub->status }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('subscriptions.show', $sub) }}" class="p-1.5 rounded-lg text-slate-400 hover:text-brand-600 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors" title="View Details">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>

                                @if($sub->status === 'pending')
                                <form action="{{ route('subscriptions.activate', $sub) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" onclick="return confirm('Activate subscription and enable RADIUS authentication?')" class="p-1.5 rounded-lg text-emerald-600 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 transition-colors" title="Activate Now">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                </form>
                                @endif

                                @if($sub->status === 'active')
                                <form action="{{ route('subscriptions.suspend', $sub) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" onclick="return confirm('Suspend subscription? Subscriber will be immediately rejected on FreeRADIUS.')" class="p-1.5 rounded-lg text-amber-600 hover:bg-amber-50 dark:hover:bg-amber-950/40 transition-colors" title="Suspend Subscription">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center text-slate-400">
                            No broadband subscriptions found matching your filters.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($subscriptions->hasPages())
        <div class="px-5 py-3 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
            {{ $subscriptions->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
