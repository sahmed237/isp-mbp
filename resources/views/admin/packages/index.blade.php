@extends('layouts.app')

@section('title', 'Internet Packages')
@section('page_title', 'Internet Service Plans')

@section('content')
<div class="space-y-5">

    <!-- Top Action Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white tracking-tight">Bandwidth Service Plans</h2>
                <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 tabular-nums">
                    {{ count($packages) }} Tiers
                </span>
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Configure CIR/MIR speed profiles, MikroTik burst thresholds, billing cycles, and RADIUS group rates.</p>
        </div>
        @can('packages.create')
        <a href="{{ route('packages.create') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-brand-600 hover:bg-brand-500 text-white font-semibold text-xs shadow-xs transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>New Service Plan</span>
        </a>
        @endcan
    </div>

    <!-- Packages Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        @forelse($packages as $pkg)
        <div class="bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-5 shadow-xs hover:border-slate-300 dark:hover:border-slate-700 transition-all flex flex-col justify-between relative overflow-hidden group">
            <div class="space-y-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] font-mono uppercase text-slate-400 font-semibold tabular-nums">{{ $pkg->code ?? 'PKG-' . $pkg->id }}</span>
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-mono font-semibold uppercase bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                                {{ $pkg->connection_type }}
                            </span>
                        </div>
                        <h3 class="mt-1 text-base font-bold text-slate-900 dark:text-white group-hover:text-brand-600 dark:group-hover:text-brand-400 transition-colors">
                            {{ $pkg->name }}
                        </h3>
                    </div>

                    @if($pkg->is_featured)
                        <span class="px-2 py-0.5 rounded-md bg-brand-500/10 text-brand-600 dark:text-brand-400 border border-brand-500/20 text-[10px] font-semibold uppercase tracking-wider">
                            Featured
                        </span>
                    @endif
                </div>

                <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2 min-h-[32px]">
                    {{ $pkg->description ?? 'Managed broadband internet access profile with automated QoS.' }}
                </p>

                <!-- Speed Metrics Banner -->
                <div class="p-3.5 rounded-xl bg-slate-50/90 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-800 grid grid-cols-2 gap-3">
                    <div>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 block">Download</span>
                        <span class="mt-0.5 text-sm font-bold text-brand-600 dark:text-brand-400 font-mono tabular-nums block">&darr; {{ $pkg->formatted_download_speed }}</span>
                    </div>
                    <div class="pl-3 border-l border-slate-200/80 dark:border-slate-700/70">
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 block">Upload</span>
                        <span class="mt-0.5 text-sm font-bold text-indigo-600 dark:text-indigo-400 font-mono tabular-nums block">&uarr; {{ $pkg->formatted_upload_speed }}</span>
                    </div>
                </div>

                <!-- Rate Limit & Cycle Metadata -->
                <div class="space-y-1.5 text-xs pt-1">
                    <div class="flex items-center justify-between text-[11px]">
                        <span class="text-slate-400">MikroTik Rate-Limit</span>
                        <span class="font-mono font-semibold text-slate-700 dark:text-slate-200 tabular-nums">{{ $pkg->toMikrotikRateLimitString() }}</span>
                    </div>
                    <div class="flex items-center justify-between text-[11px]">
                        <span class="text-slate-400">Billing Cycle</span>
                        <span class="font-medium text-slate-700 dark:text-slate-300 tabular-nums">{{ $pkg->validity_period }}d &bull; {{ ucfirst($pkg->billing_cycle) }}</span>
                    </div>
                    <div class="flex items-center justify-between text-[11px]">
                        <span class="text-slate-400">Assigned Accounts</span>
                        <span class="font-semibold text-emerald-600 dark:text-emerald-400 tabular-nums">{{ number_format($pkg->customers_count) }} active</span>
                    </div>
                </div>
            </div>

            <!-- Pricing & Actions Footer -->
            <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between">
                <div>
                    <span class="text-[10px] uppercase tracking-wider font-semibold text-slate-400 block">Tariff</span>
                    <div class="text-lg font-bold text-slate-900 dark:text-white font-mono tabular-nums">
                        ₦{{ number_format((float) $pkg->price, 2) }}
                    </div>
                </div>

                <div class="flex items-center gap-1">
                    @can('packages.view')
                    <a href="{{ route('packages.show', $pkg) }}" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-800 dark:hover:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors" title="View Details">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </a>
                    @endcan

                    @can('packages.update')
                    <a href="{{ route('packages.edit', $pkg) }}" class="p-1.5 rounded-lg text-slate-400 hover:text-brand-600 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors" title="Edit Plan">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </a>
                    @endcan

                    @can('packages.delete')
                    <form action="{{ route('packages.destroy', $pkg) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete package {{ $pkg->name }}?');" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition-colors" title="Delete Plan">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                    @endcan
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-12 text-center bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 rounded-2xl text-slate-400">
            <p class="text-sm font-semibold">No internet service plans configured yet.</p>
        </div>
        @endforelse
    </div>

</div>
@endsection
