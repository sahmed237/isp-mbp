@extends('layouts.app')

@section('title', 'Security Audit Logs')
@section('page_title', 'Immutable Audit Trail')

@section('content')
<div class="space-y-5">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white tracking-tight">Security & Operations Audit</h2>
                <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 tabular-nums">
                    {{ number_format($auditLogs->total()) }} Events
                </span>
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Append-only cryptographic audit trail of administrative state changes, logins, and policy actions.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border border-emerald-500/20 text-xs font-semibold">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                Append-Only Ledger
            </span>
        </div>
    </div>

    <!-- Filters & Search Toolbar -->
    <div class="bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-3.5 shadow-xs">
        <form method="GET" action="{{ route('audit-logs.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="relative">
                <svg class="w-4 h-4 absolute left-3 top-2.5 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search event, actor, or IP..." class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80 rounded-xl text-xs text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            </div>

            <div>
                <select name="action" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80 rounded-xl text-xs text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <option value="">All Event Classes</option>
                    <option value="login" {{ ($filters['action'] ?? '') === 'login' ? 'selected' : '' }}>Login</option>
                    <option value="logout" {{ ($filters['action'] ?? '') === 'logout' ? 'selected' : '' }}>Logout</option>
                    <option value="failed_login" {{ ($filters['action'] ?? '') === 'failed_login' ? 'selected' : '' }}>Failed Login</option>
                    <option value="created" {{ ($filters['action'] ?? '') === 'created' ? 'selected' : '' }}>Created</option>
                    <option value="updated" {{ ($filters['action'] ?? '') === 'updated' ? 'selected' : '' }}>Updated</option>
                    <option value="deleted" {{ ($filters['action'] ?? '') === 'deleted' ? 'selected' : '' }}>Deleted</option>
                </select>
            </div>

            <div>
                <select name="user_id" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80 rounded-xl text-xs text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <option value="">All Operators</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ ($filters['user_id'] ?? '') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-slate-900 dark:bg-brand-600 hover:bg-slate-800 dark:hover:bg-brand-500 text-white text-xs font-semibold rounded-xl transition-colors">
                    Apply
                </button>
                <a href="{{ route('audit-logs.index') }}" class="px-3 py-2 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 text-xs font-medium rounded-xl transition-colors">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Audit Logs Table -->
    <div class="bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-200/80 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-800/50 text-slate-400 font-semibold uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-5">Timestamp</th>
                        <th class="py-3 px-5">Operator</th>
                        <th class="py-3 px-5">Action</th>
                        <th class="py-3 px-5">Resource</th>
                        <th class="py-3 px-5">Event Summary</th>
                        <th class="py-3 px-5">Source IP</th>
                        <th class="py-3 px-5 text-right">Inspect</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                    @forelse($auditLogs as $log)
                    <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/30 transition-colors">
                        <td class="py-3 px-5 whitespace-nowrap text-slate-500 dark:text-slate-400 font-mono text-[11px] tabular-nums">
                            {{ $log->created_at->format('Y-m-d H:i:s') }}
                        </td>
                        <td class="py-3 px-5 whitespace-nowrap">
                            @if($log->user)
                                <a href="{{ route('users.show', $log->user) }}" class="font-semibold text-slate-900 dark:text-slate-100 hover:text-brand-600 dark:hover:text-brand-400">
                                    {{ $log->user_name ?? $log->user->name }}
                                </a>
                            @else
                                <span class="font-semibold text-slate-500">{{ $log->user_name ?? 'System' }}</span>
                            @endif
                        </td>
                        <td class="py-3 px-5 whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold uppercase tracking-wider
                                @if($log->action === 'created') bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border border-emerald-500/20
                                @elseif($log->action === 'updated') bg-blue-500/10 text-blue-700 dark:text-blue-400 border border-blue-500/20
                                @elseif($log->action === 'deleted') bg-rose-500/10 text-rose-700 dark:text-rose-400 border border-rose-500/20
                                @elseif($log->action === 'login') bg-indigo-500/10 text-indigo-700 dark:text-indigo-400 border border-indigo-500/20
                                @elseif($log->action === 'failed_login') bg-amber-500/10 text-amber-700 dark:text-amber-400 border border-amber-500/20
                                @else bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 @endif
                            ">
                                {{ str_replace('_', ' ', $log->action) }}
                            </span>
                        </td>
                        <td class="py-3 px-5 whitespace-nowrap text-slate-600 dark:text-slate-300 font-mono text-[11px] tabular-nums">
                            @if($log->auditable_type)
                                {{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="py-3 px-5 text-slate-700 dark:text-slate-200 max-w-xs truncate" title="{{ $log->description }}">
                            {{ $log->description }}
                        </td>
                        <td class="py-3 px-5 whitespace-nowrap text-slate-500 dark:text-slate-400 font-mono text-[11px] tabular-nums">
                            {{ $log->ip_address ?? '—' }}
                        </td>
                        <td class="py-3 px-5 whitespace-nowrap text-right">
                            <a href="{{ route('audit-logs.show', $log) }}" class="p-1.5 rounded-lg text-slate-400 hover:text-brand-600 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors inline-flex" title="Inspect Diff Payload">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400">
                            No audit log records found matching the specified criteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($auditLogs->hasPages())
        <div class="px-5 py-3 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
            {{ $auditLogs->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
