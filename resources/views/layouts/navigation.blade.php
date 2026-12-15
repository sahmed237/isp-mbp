<aside
    :class="[
        sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
        sidebarCollapsed ? 'lg:w-[72px]' : 'lg:w-64'
    ]"
    class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-950 border-r border-slate-800/80 text-slate-400 flex flex-col transition-all duration-200 ease-out lg:static lg:inset-auto select-none shrink-0"
>
    <!-- Brand & Organization Header -->
    <div class="h-15 min-h-[60px] flex items-center justify-between px-4 border-b border-slate-800/80">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 min-w-0 group" title="ISP-MBP Console">
            <div class="w-9 h-9 rounded-xl bg-brand-600 flex items-center justify-center text-white shadow-md shadow-brand-600/25 ring-1 ring-white/15 shrink-0 group-hover:bg-brand-500 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <div x-show="!sidebarCollapsed" x-transition.opacity class="flex flex-col min-w-0">
                <span class="font-bold text-sm tracking-tight text-white truncate leading-tight">
                    ISP-MBP
                </span>
                <span class="text-[11px] text-slate-400 truncate leading-tight">
                    {{ Auth::user()->organization?->name ?? 'Operations Control' }}
                </span>
            </div>
        </a>

        <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-slate-800/70">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <!-- Active Scope / Branch Pill -->
    <div x-show="!sidebarCollapsed" class="px-4 py-2.5 border-b border-slate-800/70 bg-slate-900/40 flex items-center justify-between gap-2 text-[11px]">
        <div class="flex items-center gap-2 min-w-0">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span>
            <span class="text-slate-300 font-medium truncate">{{ Auth::user()->branch?->name ?? 'All Branches' }}</span>
        </div>
        <span class="text-[10px] font-mono font-semibold uppercase px-1.5 py-0.5 rounded bg-slate-800 text-slate-300 border border-slate-700/70 shrink-0">
            {{ Str::limit(Auth::user()->roles->first()?->name ?? 'Staff', 14) }}
        </span>
    </div>

    <!-- Scrollable Navigation Menu -->
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5 text-[13px]">

        <!-- OVERVIEW -->
        @can('dashboard.view')
        <div>
            <a
                href="{{ route('dashboard') }}"
                title="Operations Dashboard"
                :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : 'px-3'"
                class="flex items-center gap-3 py-2 rounded-lg font-medium transition-all {{ request()->routeIs('dashboard') ? 'bg-brand-600/15 text-white ring-1 ring-brand-500/30' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-100' }}"
            >
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dashboard') ? 'text-brand-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"/></svg>
                <span x-show="!sidebarCollapsed" class="truncate">Dashboard</span>
            </a>
        </div>
        @endcan

        <!-- SUBSCRIBERS & CRM -->
        @canany(['customers.view', 'resellers.view'])
        <div class="space-y-0.5">
            <div x-show="!sidebarCollapsed" class="px-3 pb-1.5 text-[10px] font-semibold uppercase tracking-widest text-slate-500">
                Subscribers &amp; CRM
            </div>

            @can('customers.view')
            @php
                $isCustomersMain = request()->routeIs('customers.index', 'customers.show', 'customers.create', 'customers.edit');
            @endphp
            <a
                href="{{ route('customers.index') }}"
                title="Subscribers"
                :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : 'px-3'"
                class="flex items-center gap-3 py-2 rounded-lg font-medium transition-all {{ $isCustomersMain ? 'bg-brand-600/15 text-white ring-1 ring-brand-500/30' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-100' }}"
            >
                <svg class="w-4 h-4 shrink-0 {{ $isCustomersMain ? 'text-brand-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span x-show="!sidebarCollapsed" class="truncate">Subscribers</span>
            </a>

            <div x-show="!sidebarCollapsed" class="pl-6 space-y-0.5 border-l border-slate-800/80 ml-4.5 my-1">
                <a href="{{ route('customers.groups.index') }}" class="block px-3 py-1.5 rounded-md text-xs transition-colors {{ request()->routeIs('customers.groups.*') ? 'text-white font-semibold bg-slate-900' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900/60' }}">
                    Customer Groups
                </a>
                <a href="{{ route('customers.documents.index') }}" class="block px-3 py-1.5 rounded-md text-xs transition-colors {{ request()->routeIs('customers.documents.*') ? 'text-white font-semibold bg-slate-900' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900/60' }}">
                    KYC Documents
                </a>
                <a href="{{ route('customers.locations.index') }}" class="block px-3 py-1.5 rounded-md text-xs transition-colors {{ request()->routeIs('customers.locations.*') ? 'text-white font-semibold bg-slate-900' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900/60' }}">
                    Site Locations
                </a>
            </div>
            @endcan

            @can('resellers.view')
            <a
                href="{{ route('resellers.index') }}"
                title="Voucher Agents & Resellers"
                :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : 'px-3 justify-between'"
                class="flex items-center py-2 rounded-lg font-medium transition-all {{ request()->routeIs('resellers.*') ? 'bg-brand-600/15 text-white ring-1 ring-brand-500/30' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-100' }}"
            >
                <div class="flex items-center gap-3 min-w-0">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('resellers.*') ? 'text-brand-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    <span x-show="!sidebarCollapsed" class="truncate">Voucher Agents</span>
                </div>
                @if(($navPendingResellersCount ?? 0) > 0)
                    <span x-show="!sidebarCollapsed" class="px-1.5 py-0.5 rounded-full text-[10px] font-bold tabular-nums bg-amber-500/20 text-amber-300 border border-amber-500/30">
                        {{ $navPendingResellersCount }}
                    </span>
                @endif
            </a>
            @endcan
        </div>
        @endcanany

        <!-- BILLING & COMMERCIAL -->
        @canany(['packages.view', 'subscriptions.view', 'invoices.view', 'payments.view', 'radius.users.view'])
        <div class="space-y-0.5">
            <div x-show="!sidebarCollapsed" class="px-3 pb-1.5 text-[10px] font-semibold uppercase tracking-widest text-slate-500">
                Billing &amp; Commercial
            </div>

            @can('packages.view')
            <a
                href="{{ route('packages.index') }}"
                title="Internet Packages"
                :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : 'px-3'"
                class="flex items-center gap-3 py-2 rounded-lg font-medium transition-all {{ request()->routeIs('packages.*') ? 'bg-brand-600/15 text-white ring-1 ring-brand-500/30' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-100' }}"
            >
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('packages.*') ? 'text-brand-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <span x-show="!sidebarCollapsed" class="truncate">Service Plans</span>
            </a>
            @endcan

            @can('subscriptions.view')
            <a
                href="{{ route('subscriptions.index') }}"
                title="Subscriptions"
                :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : 'px-3'"
                class="flex items-center gap-3 py-2 rounded-lg font-medium transition-all {{ request()->routeIs('subscriptions.*') ? 'bg-brand-600/15 text-white ring-1 ring-brand-500/30' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-100' }}"
            >
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('subscriptions.*') ? 'text-brand-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                <span x-show="!sidebarCollapsed" class="truncate">Subscriptions</span>
            </a>
            @endcan

            @can('invoices.view')
            <a
                href="{{ route('invoices.index') }}"
                title="Invoices"
                :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : 'px-3'"
                class="flex items-center gap-3 py-2 rounded-lg font-medium transition-all {{ request()->routeIs('invoices.*') ? 'bg-brand-600/15 text-white ring-1 ring-brand-500/30' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-100' }}"
            >
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('invoices.*') ? 'text-brand-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>
                <span x-show="!sidebarCollapsed" class="truncate">Invoices</span>
            </a>
            @endcan

            @can('payments.view')
            <a
                href="{{ route('payments.index') }}"
                title="Payments"
                :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : 'px-3'"
                class="flex items-center gap-3 py-2 rounded-lg font-medium transition-all {{ request()->routeIs('payments.*') ? 'bg-brand-600/15 text-white ring-1 ring-brand-500/30' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-100' }}"
            >
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('payments.*') ? 'text-brand-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                <span x-show="!sidebarCollapsed" class="truncate">Payments</span>
            </a>
            @endcan

            @canany(['radius.users.view', 'subscriptions.view', 'payments.view'])
            <a
                href="{{ route('vouchers.index') }}"
                title="Hotspot Vouchers"
                :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : 'px-3'"
                class="flex items-center gap-3 py-2 rounded-lg font-medium transition-all {{ request()->routeIs('vouchers.*') ? 'bg-brand-600/15 text-white ring-1 ring-brand-500/30' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-100' }}"
            >
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('vouchers.*') ? 'text-brand-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                <span x-show="!sidebarCollapsed" class="truncate">Hotspot Vouchers</span>
            </a>
            @endcanany
        </div>
        @endcanany

        <!-- NETWORK & AAA -->
        @canany(['network.devices.view', 'radius.users.view'])
        <div class="space-y-0.5">
            <div x-show="!sidebarCollapsed" class="px-3 pb-1.5 text-[10px] font-semibold uppercase tracking-widest text-slate-500">
                Network &amp; AAA
            </div>

            @can('radius.users.view')
            <a
                href="{{ route('radius.index') }}"
                title="FreeRADIUS AAA"
                :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : 'px-3 justify-between'"
                class="flex items-center py-2 rounded-lg font-medium transition-all {{ request()->routeIs('radius.*') ? 'bg-brand-600/15 text-white ring-1 ring-brand-500/30' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-100' }}"
            >
                <div class="flex items-center gap-3 min-w-0">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('radius.*') ? 'text-brand-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                    <span x-show="!sidebarCollapsed" class="truncate">FreeRADIUS AAA</span>
                </div>
                <span x-show="!sidebarCollapsed" class="w-1.5 h-1.5 rounded-full bg-emerald-400" title="RADIUS Engine Active"></span>
            </a>
            @endcan

            @can('network.devices.view')
            <a
                href="{{ route('network-devices.index') }}"
                title="Network Infrastructure"
                :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : 'px-3'"
                class="flex items-center gap-3 py-2 rounded-lg font-medium transition-all {{ request()->routeIs('network-devices.*') ? 'bg-brand-600/15 text-white ring-1 ring-brand-500/30' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-100' }}"
            >
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('network-devices.*') ? 'text-brand-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/></svg>
                <span x-show="!sidebarCollapsed" class="truncate">Network Devices</span>
            </a>
            @endcan
        </div>
        @endcanany

        <!-- GOVERNANCE & ADMINISTRATION -->
        @canany(['audit_logs.view', 'users.view', 'roles.view', 'organizations.view', 'branches.view', 'settings.view'])
        <div class="space-y-0.5">
            <div x-show="!sidebarCollapsed" class="px-3 pb-1.5 text-[10px] font-semibold uppercase tracking-widest text-slate-500">
                Administration
            </div>

            @can('branches.view')
            <a
                href="{{ route('branches.index') }}"
                title="Branches & Service Areas"
                :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : 'px-3'"
                class="flex items-center gap-3 py-2 rounded-lg font-medium transition-all {{ request()->routeIs('branches.*') ? 'bg-brand-600/15 text-white ring-1 ring-brand-500/30' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-100' }}"
            >
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('branches.*') ? 'text-brand-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span x-show="!sidebarCollapsed" class="truncate">Branches &amp; POPs</span>
            </a>
            @endcan

            @can('organizations.view')
            <a
                href="{{ route('organizations.index') }}"
                title="Organizations"
                :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : 'px-3'"
                class="flex items-center gap-3 py-2 rounded-lg font-medium transition-all {{ request()->routeIs('organizations.*') ? 'bg-brand-600/15 text-white ring-1 ring-brand-500/30' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-100' }}"
            >
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('organizations.*') ? 'text-brand-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                <span x-show="!sidebarCollapsed" class="truncate">Organizations</span>
            </a>
            @endcan

            @can('users.view')
            <a
                href="{{ route('users.index') }}"
                title="Staff Users"
                :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : 'px-3'"
                class="flex items-center gap-3 py-2 rounded-lg font-medium transition-all {{ request()->routeIs('users.*') ? 'bg-brand-600/15 text-white ring-1 ring-brand-500/30' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-100' }}"
            >
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('users.*') ? 'text-brand-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span x-show="!sidebarCollapsed" class="truncate">Staff Users</span>
            </a>
            @endcan

            @can('roles.view')
            <a
                href="{{ route('roles.index') }}"
                title="Roles & RBAC"
                :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : 'px-3'"
                class="flex items-center gap-3 py-2 rounded-lg font-medium transition-all {{ request()->routeIs('roles.*') ? 'bg-brand-600/15 text-white ring-1 ring-brand-500/30' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-100' }}"
            >
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('roles.*') ? 'text-brand-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                <span x-show="!sidebarCollapsed" class="truncate">Roles &amp; RBAC</span>
            </a>
            @endcan

            @can('audit_logs.view')
            <a
                href="{{ route('audit-logs.index') }}"
                title="Audit Trail Logs"
                :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : 'px-3'"
                class="flex items-center gap-3 py-2 rounded-lg font-medium transition-all {{ request()->routeIs('audit-logs.*') ? 'bg-brand-600/15 text-white ring-1 ring-brand-500/30' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-100' }}"
            >
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('audit-logs.*') ? 'text-brand-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span x-show="!sidebarCollapsed" class="truncate">Audit Trail</span>
            </a>
            @endcan

            @if(Auth::user()->isSuperAdmin() || Auth::user()->can('settings.view'))
            <a
                href="{{ route('settings.index') }}"
                title="System Settings"
                :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : 'px-3'"
                class="flex items-center gap-3 py-2 rounded-lg font-medium transition-all {{ request()->routeIs('settings.*') ? 'bg-brand-600/15 text-white ring-1 ring-brand-500/30' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-100' }}"
            >
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('settings.*') ? 'text-brand-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span x-show="!sidebarCollapsed" class="truncate">System Settings</span>
            </a>
            @endif
        </div>
        @endcanany

    </nav>

    <!-- External Portal Shortcut -->
    <div x-show="!sidebarCollapsed" class="px-3 py-2.5 border-t border-slate-800/80">
        <a href="{{ route('portal.login') }}" target="_blank" class="flex items-center justify-between px-3 py-2 rounded-lg bg-slate-900 hover:bg-slate-800/90 text-slate-300 hover:text-white border border-slate-800 text-xs font-medium transition-colors">
            <span class="flex items-center gap-2">
                <svg class="w-3.5 h-3.5 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>Subscriber Portal</span>
            </span>
            <span class="text-[10px] font-mono text-slate-500">EXT</span>
        </a>
    </div>

    <!-- Staff Profile Footer -->
    <div class="p-3 border-t border-slate-800/80 bg-slate-950 flex items-center" :class="sidebarCollapsed ? 'lg:justify-center' : 'justify-between gap-2'">
        <a href="{{ route('profile') }}" class="flex items-center gap-2.5 min-w-0 group" title="{{ Auth::user()->name }}">
            <div class="w-8 h-8 rounded-lg bg-slate-800 border border-slate-700/80 flex items-center justify-center font-semibold text-xs text-brand-300 group-hover:border-brand-500/50 transition-colors shrink-0">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div x-show="!sidebarCollapsed" class="min-w-0">
                <div class="text-xs font-semibold text-slate-200 truncate group-hover:text-white">{{ Auth::user()->name }}</div>
                <div class="text-[11px] text-slate-500 truncate">{{ Auth::user()->email }}</div>
            </div>
        </a>

        <form x-show="!sidebarCollapsed" action="{{ route('logout') }}" method="POST" class="shrink-0">
            @csrf
            <button type="submit" title="Sign Out" class="p-1.5 text-slate-500 hover:text-rose-400 hover:bg-slate-900 rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            </button>
        </form>
    </div>
</aside>
