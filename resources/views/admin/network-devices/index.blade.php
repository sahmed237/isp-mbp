@extends('layouts.app')

@section('title', 'Network Infrastructure Devices')
@section('page_title', 'Network Infrastructure')

@section('content')
<div class="space-y-5">

    <!-- Top Action Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white tracking-tight">Network Nodes & Hardware</h2>
                <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 tabular-nums">
                    {{ number_format($devices->total()) }} Nodes
                </span>
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Manage MikroTik BNG routers, core switches, GPON OLTs, wireless sectors, and managed CPEs.</p>
        </div>
        @can('network.devices.create')
        <a href="{{ route('network-devices.create') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-brand-600 hover:bg-brand-500 text-white font-semibold text-xs shadow-xs transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Register Device</span>
        </a>
        @endcan
    </div>

    <!-- Filters & Search Toolbar -->
    <div class="bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-3.5 shadow-xs">
        <form action="{{ route('network-devices.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="relative lg:col-span-2">
                <svg class="w-4 h-4 absolute left-3 top-2.5 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input
                    type="text"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Search device name, management IP, hostname, vendor..."
                    class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80 rounded-xl text-xs text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500"
                >
            </div>

            <div>
                <select name="device_type" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80 rounded-xl text-xs text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <option value="">All Hardware Classes</option>
                    <option value="mikrotik_router" {{ ($filters['device_type'] ?? '') === 'mikrotik_router' ? 'selected' : '' }}>MikroTik Router</option>
                    <option value="core_router" {{ ($filters['device_type'] ?? '') === 'core_router' ? 'selected' : '' }}>Core Router</option>
                    <option value="switch" {{ ($filters['device_type'] ?? '') === 'switch' ? 'selected' : '' }}>Access Switch</option>
                    <option value="olt" {{ ($filters['device_type'] ?? '') === 'olt' ? 'selected' : '' }}>GPON / EPON OLT</option>
                    <option value="access_point" {{ ($filters['device_type'] ?? '') === 'access_point' ? 'selected' : '' }}>Access Point (AP)</option>
                    <option value="tower" {{ ($filters['device_type'] ?? '') === 'tower' ? 'selected' : '' }}>Tower / Base Station</option>
                    <option value="cpe" {{ ($filters['device_type'] ?? '') === 'cpe' ? 'selected' : '' }}>Customer CPE</option>
                </select>
            </div>

            <div>
                <select name="status" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80 rounded-xl text-xs text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <option value="">All States</option>
                    <option value="online" {{ ($filters['status'] ?? '') === 'online' ? 'selected' : '' }}>Online</option>
                    <option value="offline" {{ ($filters['status'] ?? '') === 'offline' ? 'selected' : '' }}>Offline</option>
                    <option value="warning" {{ ($filters['status'] ?? '') === 'warning' ? 'selected' : '' }}>Warning</option>
                    <option value="maintenance" {{ ($filters['status'] ?? '') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-3 rounded-xl bg-slate-900 dark:bg-brand-600 hover:bg-slate-800 dark:hover:bg-brand-500 text-white font-semibold text-xs transition-colors">
                    Apply
                </button>
                <a href="{{ route('network-devices.index') }}" class="py-2 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 text-xs text-center font-medium transition-colors">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Network Devices Table -->
    <div class="bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600 dark:text-slate-300">
                <thead class="bg-slate-50/80 dark:bg-slate-800/50 border-b border-slate-200/80 dark:border-slate-800 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="py-3 px-4">Node Identity</th>
                        <th class="py-3 px-4">Role / Class</th>
                        <th class="py-3 px-4">Management IP</th>
                        <th class="py-3 px-4">Platform</th>
                        <th class="py-3 px-4">POP / Branch</th>
                        <th class="py-3 px-4">Telemetry</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                    @forelse($devices as $dev)
                    <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/30 transition-colors">
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/></svg>
                                </div>
                                <div>
                                    <a href="{{ route('network-devices.show', $dev) }}" class="font-semibold text-slate-900 dark:text-white hover:text-brand-600 dark:hover:text-brand-400 block font-mono text-xs">
                                        {{ $dev->name }}
                                    </a>
                                    <span class="text-[11px] text-slate-400">{{ $dev->location ?? 'Core Rack' }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 px-4">
                            <span class="inline-flex px-2 py-0.5 rounded-md text-[10px] font-semibold uppercase bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                                {{ $dev->device_type_label }}
                            </span>
                        </td>
                        <td class="py-3 px-4 font-mono tabular-nums">
                            <div class="font-semibold text-slate-800 dark:text-slate-200">{{ $dev->ip_address }}</div>
                            <div class="text-[10px] text-slate-400">{{ $dev->hostname ?? 'Direct IP' }}</div>
                        </td>
                        <td class="py-3 px-4">
                            <div class="font-medium text-slate-800 dark:text-slate-200">{{ $dev->vendor ?? 'Generic' }}</div>
                            <div class="text-[11px] text-slate-400">{{ $dev->model ?? 'Standard' }}</div>
                        </td>
                        <td class="py-3 px-4 text-slate-500 dark:text-slate-400">
                            {{ $dev->branch?->name ?? 'HQ Core POP' }}
                        </td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold capitalize {{ $dev->status_badge_class }}">
                                <span class="w-1.5 h-1.5 rounded-full bg-current {{ $dev->status === 'online' ? '' : 'animate-pulse' }}"></span>
                                {{ $dev->status }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-1.5">
                                @can('network.devices.test_connection')
                                <form action="{{ route('network-devices.test-connection', $dev) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-emerald-500/10 text-slate-600 dark:text-slate-300 hover:text-emerald-600 dark:hover:text-emerald-400 font-semibold text-[11px] border border-slate-200/80 dark:border-slate-700 transition-colors" title="Probe ICMP & RouterOS API">
                                        Probe
                                    </button>
                                </form>
                                @endcan

                                @can('network.devices.view')
                                <a href="{{ route('network-devices.show', $dev) }}" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-800 dark:hover:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors" title="View Node">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                @endcan

                                @can('network.devices.update')
                                <a href="{{ route('network-devices.edit', $dev) }}" class="p-1.5 rounded-lg text-slate-400 hover:text-brand-600 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors" title="Edit Node">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                @endcan

                                @can('network.devices.delete')
                                <form action="{{ route('network-devices.destroy', $dev) }}" method="POST" onsubmit="return confirm('Delete network device {{ $dev->name }}?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition-colors" title="Delete Node">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400">
                            No network devices registered yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($devices->hasPages())
        <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
            {{ $devices->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
