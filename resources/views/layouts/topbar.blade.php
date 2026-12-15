<header class="h-[60px] shrink-0 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800/80 flex items-center justify-between px-4 sm:px-6 lg:px-8 z-30">

    <!-- Left: Sidebar Toggle + Breadcrumb Context -->
    <div class="flex items-center gap-3 min-w-0">
        <!-- Mobile Drawer Button -->
        <button
            type="button"
            @click="sidebarOpen = !sidebarOpen"
            class="lg:hidden p-2 -ml-1.5 rounded-lg text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
            aria-label="Open navigation"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>

        <!-- Desktop Collapse Rail Button -->
        <button
            type="button"
            @click="toggleSidebarCollapse()"
            class="hidden lg:inline-flex p-1.5 -ml-1 rounded-lg text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
            :title="sidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar'"
        >
            <svg class="w-4 h-4 transition-transform duration-200" :class="sidebarCollapsed ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
            </svg>
        </button>

        <div class="hidden lg:block h-4 w-px bg-slate-200 dark:bg-slate-800"></div>

        <!-- Breadcrumb & Page Title -->
        <div class="flex items-center gap-2 min-w-0">
            <span class="text-xs font-medium text-slate-400 dark:text-slate-500 hidden sm:inline shrink-0">
                {{ Auth::user()->organization?->code ?? 'CONSOLE' }}
            </span>
            <svg class="w-3.5 h-3.5 text-slate-300 dark:text-slate-700 hidden sm:block shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <h1 class="font-semibold text-slate-900 dark:text-white text-sm sm:text-base tracking-tight truncate">
                @yield('page_title', 'Dashboard')
            </h1>
        </div>
    </div>

    <!-- Right: Command Bar, Quick Create, Alerts, Appearance, Profile -->
    <div class="flex items-center gap-2 sm:gap-2.5">

        <!-- Command Palette Search Trigger -->
        <button
            type="button"
            @click="searchModalOpen = true; $nextTick(() => $refs.searchInput?.focus())"
            class="flex items-center justify-between gap-3 px-3 py-1.5 rounded-lg bg-slate-100/80 dark:bg-slate-800/80 border border-slate-200/80 dark:border-slate-700/80 text-slate-500 dark:text-slate-400 hover:border-slate-300 dark:hover:border-slate-600 hover:text-slate-700 dark:hover:text-slate-200 text-xs transition-all md:w-56 lg:w-64"
        >
            <span class="flex items-center gap-2 truncate">
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <span class="hidden md:inline truncate">Search subscribers, IPs...</span>
            </span>
            <kbd class="hidden md:inline-flex items-center px-1.5 py-0.5 text-[10px] font-mono font-medium bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded text-slate-400 shrink-0">Ctrl K</kbd>
        </button>

        <!-- Quick Create Menu -->
        @canany(['customers.create', 'invoices.create', 'packages.create', 'network.devices.create'])
        <div class="relative" x-data="{ open: false }">
            <button
                type="button"
                @click="open = !open"
                class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-lg bg-brand-600 hover:bg-brand-500 text-white text-xs font-semibold shadow-xs transition-colors"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.3" d="M12 4v16m8-8H4"/></svg>
                <span class="hidden sm:inline">Quick Action</span>
            </button>

            <div
                x-show="open"
                x-cloak
                x-transition
                @click.outside="open = false"
                class="absolute right-0 mt-2 w-52 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-xl py-1.5 z-50 text-xs"
            >
                <div class="px-3 py-1.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                    Provision &amp; Billing
                </div>
                @can('customers.create')
                <a href="{{ route('customers.create') }}" class="flex items-center gap-2.5 px-3 py-2 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 font-medium">
                    <svg class="w-4 h-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    <span>New Subscriber</span>
                </a>
                @endcan
                @can('invoices.create')
                <a href="{{ route('invoices.create') }}" class="flex items-center gap-2.5 px-3 py-2 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 font-medium">
                    <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>
                    <span>Generate Invoice</span>
                </a>
                @endcan
                @can('packages.create')
                <a href="{{ route('packages.create') }}" class="flex items-center gap-2.5 px-3 py-2 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 font-medium">
                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span>Create Service Plan</span>
                </a>
                @endcan
                @can('network.devices.create')
                <a href="{{ route('network-devices.create') }}" class="flex items-center gap-2.5 px-3 py-2 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 font-medium">
                    <svg class="w-4 h-4 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2"/></svg>
                    <span>Register NAS / Router</span>
                </a>
                @endcan
            </div>
        </div>
        @endcanany

        <!-- Appearance Toggle -->
        <button
            @click="toggleTheme()"
            type="button"
            class="p-2 rounded-lg text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
            title="Toggle appearance"
        >
            <svg x-show="!darkMode" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
            <svg x-show="darkMode" x-cloak class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        </button>

        <!-- Live Operations & Device Alerts Popover -->
        @php
            $alertCount = ($topbarAlertDevices ?? collect())->count() + (($navPendingResellersCount ?? 0) > 0 ? 1 : 0);
        @endphp
        <div class="relative" x-data="{ open: false }">
            <button
                type="button"
                @click="open = !open"
                class="relative p-2 rounded-lg text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                title="Operational Feed"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                @if($alertCount > 0)
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-amber-500 ring-2 ring-white dark:ring-slate-900"></span>
                @endif
            </button>

            <div
                x-show="open"
                x-cloak
                x-transition
                @click.outside="open = false"
                class="absolute right-0 mt-2 w-80 sm:w-96 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden z-50"
            >
                <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/70 dark:bg-slate-950/40">
                    <span class="font-semibold text-xs text-slate-900 dark:text-white">Operational Feed</span>
                    <span class="text-[10px] font-mono font-semibold px-2 py-0.5 rounded-full {{ $alertCount > 0 ? 'bg-amber-500/15 text-amber-600 dark:text-amber-400' : 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400' }}">
                        {{ $alertCount > 0 ? "{$alertCount} Attention" : 'All Nominal' }}
                    </span>
                </div>

                <div class="divide-y divide-slate-100 dark:divide-slate-800 max-h-80 overflow-y-auto text-xs">
                    @if(($navPendingResellersCount ?? 0) > 0 && Auth::user()->can('resellers.view'))
                        <a href="{{ route('resellers.index', ['status' => 'pending']) }}" class="p-3.5 hover:bg-slate-50 dark:hover:bg-slate-800/60 flex items-start gap-3 transition-colors">
                            <span class="w-7 h-7 rounded-lg bg-amber-500/15 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="font-semibold text-slate-900 dark:text-slate-100">{{ $navPendingResellersCount }} Pending Agent KYC Application(s)</div>
                                <div class="text-slate-500 dark:text-slate-400 text-[11px] mt-0.5">Awaiting compliance verification and approval.</div>
                            </div>
                        </a>
                    @endif

                    @foreach(($topbarAlertDevices ?? collect()) as $dev)
                        <a href="{{ route('network-devices.show', $dev) }}" class="p-3.5 hover:bg-slate-50 dark:hover:bg-slate-800/60 flex items-start gap-3 transition-colors">
                            <span class="w-7 h-7 rounded-lg {{ $dev->status === 'offline' ? 'bg-rose-500/15 text-rose-500' : 'bg-amber-500/15 text-amber-500' }} flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="font-semibold text-slate-900 dark:text-slate-100 truncate">{{ $dev->name }} ({{ strtoupper($dev->status) }})</div>
                                <div class="text-slate-500 dark:text-slate-400 text-[11px] font-mono mt-0.5">{{ $dev->ip_address }} &bull; {{ $dev->location ?? 'Core Network' }}</div>
                            </div>
                        </a>
                    @endforeach

                    @forelse(($topbarRecentAudits ?? collect()) as $audit)
                        <div class="p-3.5 flex items-start gap-3">
                            <span class="w-7 h-7 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 flex items-center justify-center shrink-0 mt-0.5 font-mono text-[10px] font-bold uppercase">
                                {{ substr($audit->action, 0, 3) }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="font-medium text-slate-800 dark:text-slate-200 line-clamp-2">{{ $audit->description }}</div>
                                <div class="text-[10px] text-slate-400 mt-1">{{ $audit->created_at?->diffForHumans() }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-slate-400">No recent operational events.</div>
                    @endforelse
                </div>

                @can('audit_logs.view')
                <div class="px-4 py-2.5 border-t border-slate-100 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/40 text-center">
                    <a href="{{ route('audit-logs.index') }}" class="text-xs font-semibold text-brand-600 dark:text-brand-400 hover:underline">
                        Open Security Audit Ledger &rarr;
                    </a>
                </div>
                @endcan
            </div>
        </div>

        <div class="hidden sm:block h-5 w-px bg-slate-200 dark:bg-slate-800 mx-0.5"></div>

        <!-- User Account Dropdown -->
        <div class="relative" x-data="{ open: false }">
            <button
                type="button"
                @click="open = !open"
                class="flex items-center gap-2.5 p-1 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
            >
                <div class="w-8 h-8 rounded-lg bg-slate-900 dark:bg-brand-600 text-white font-semibold text-xs flex items-center justify-center shadow-xs">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="hidden md:flex flex-col text-left">
                    <span class="text-xs font-semibold text-slate-900 dark:text-slate-100 leading-tight">{{ Auth::user()->name }}</span>
                    <span class="text-[10px] text-slate-500 dark:text-slate-400 leading-tight">{{ Auth::user()->roles->first()?->name ?? 'Operations Staff' }}</span>
                </div>
                <svg class="w-3.5 h-3.5 text-slate-400 hidden md:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>

            <div
                x-show="open"
                x-cloak
                x-transition
                @click.outside="open = false"
                class="absolute right-0 mt-2 w-60 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-xl py-1.5 z-50 text-xs"
            >
                <div class="px-3.5 py-2.5 border-b border-slate-100 dark:border-slate-800">
                    <div class="font-semibold text-slate-900 dark:text-white truncate">{{ Auth::user()->name }}</div>
                    <div class="text-slate-400 truncate text-[11px]">{{ Auth::user()->email }}</div>
                    <div class="mt-1.5 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-brand-50 dark:bg-brand-500/10 text-brand-700 dark:text-brand-300">
                        {{ Auth::user()->organization?->name ?? 'Global Console' }}
                    </div>
                </div>

                <a href="{{ route('profile') }}" class="flex items-center gap-2.5 px-3.5 py-2 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 font-medium">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>Profile &amp; Credentials</span>
                </a>

                @if(Auth::user()->isSuperAdmin() || Auth::user()->can('settings.view'))
                <a href="{{ route('settings.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 font-medium">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Platform Settings</span>
                </a>
                @endif

                @can('audit_logs.view')
                <a href="{{ route('audit-logs.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 font-medium">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Audit Activity</span>
                </a>
                @endcan

                <div class="border-t border-slate-100 dark:border-slate-800 my-1"></div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2.5 px-3.5 py-2 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 text-left font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </div>

    </div>
</header>
