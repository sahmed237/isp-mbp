<div
    x-show="searchModalOpen"
    x-cloak
    @keydown.escape.window="searchModalOpen = false"
    @keydown.window.prevent.cmd.k="searchModalOpen = true; $nextTick(() => $refs.searchInput?.focus())"
    @keydown.window.prevent.ctrl.k="searchModalOpen = true; $nextTick(() => $refs.searchInput?.focus())"
    class="fixed inset-0 z-50 overflow-y-auto p-4 sm:p-6 md:p-20"
>
    <!-- Backdrop -->
    <div x-transition.opacity class="fixed inset-0 bg-slate-950/65 backdrop-blur-xs" @click="searchModalOpen = false"></div>

    <!-- Command Palette Dialog -->
    <div x-transition class="relative mx-auto max-w-xl rounded-2xl bg-white dark:bg-slate-900 shadow-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
        @php
            $searchAction = route('customers.index');
            $searchPlaceholder = 'Search subscribers by name, account ID, PPPoE user, phone, or IP...';
            if (! auth()->user()?->can('customers.view')) {
                if (auth()->user()?->can('network.devices.view')) {
                    $searchAction = route('network-devices.index');
                    $searchPlaceholder = 'Search routers, OLTs, IP addresses, or hostnames...';
                } elseif (auth()->user()?->can('invoices.view')) {
                    $searchAction = route('invoices.index');
                    $searchPlaceholder = 'Search invoice numbers or subscriber accounts...';
                }
            }
        @endphp

        <form action="{{ $searchAction }}" method="GET" class="relative border-b border-slate-100 dark:border-slate-800">
            <svg class="pointer-events-none absolute left-4 top-3.5 h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input
                type="text"
                name="search"
                class="h-12 w-full border-0 bg-transparent pl-12 pr-4 text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:ring-0 text-sm outline-none"
                placeholder="{{ $searchPlaceholder }}"
                x-ref="searchInput"
            >
        </form>

        <!-- Quick Console Destinations -->
        <div class="p-3 space-y-2">
            <div class="px-2 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                Quick Navigation
            </div>
            <div class="grid grid-cols-2 gap-1.5 text-xs">
                @can('customers.view')
                <a href="{{ route('customers.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 font-medium transition-colors">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-500"></span>
                    <span>Subscribers Directory</span>
                </a>
                @endcan
                @can('radius.users.view')
                <a href="{{ route('radius.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 font-medium transition-colors">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    <span>FreeRADIUS Active Sessions</span>
                </a>
                @endcan
                @can('invoices.view')
                <a href="{{ route('invoices.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 font-medium transition-colors">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                    <span>Billing Invoices</span>
                </a>
                @endcan
                @can('network.devices.view')
                <a href="{{ route('network-devices.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 font-medium transition-colors">
                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-500"></span>
                    <span>Network Routers &amp; NAS</span>
                </a>
                @endcan
            </div>
        </div>

        <div class="border-t border-slate-100 dark:border-slate-800 px-4 py-2.5 text-[11px] text-slate-500 dark:text-slate-400 bg-slate-50 dark:bg-slate-950/60 flex items-center justify-between">
            <span>Press <kbd class="font-mono bg-white dark:bg-slate-800 px-1.5 py-0.5 rounded border border-slate-200 dark:border-slate-700">Enter</kbd> to search</span>
            <button type="button" @click="searchModalOpen = false" class="hover:text-slate-800 dark:hover:text-slate-200 font-medium">ESC to close</button>
        </div>
    </div>
</div>
