@extends('layouts.app')

@section('title', $info['title'])
@section('page_title', $info['title'])

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xs space-y-4">
        <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-md bg-brand-50 dark:bg-brand-500/10 text-brand-700 dark:text-brand-300 border border-brand-200/60 dark:border-brand-500/20 text-[11px] font-semibold uppercase tracking-wider">
            <span>{{ $info['category'] }}</span>
        </div>

        <div class="space-y-2">
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">{{ $info['title'] }}</h2>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 max-w-2xl leading-relaxed">{{ $info['desc'] }}</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-3">
            @foreach($info['features'] as $feature)
                <div class="flex items-center gap-3 p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200/70 dark:border-slate-800">
                    <span class="w-7 h-7 rounded-lg bg-brand-500/10 text-brand-600 dark:text-brand-400 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/></svg>
                    </span>
                    <span class="text-xs font-semibold text-slate-800 dark:text-slate-200">{{ $feature }}</span>
                </div>
            @endforeach
        </div>

        <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center gap-3">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-900 dark:bg-white text-white dark:text-slate-900 hover:opacity-90 font-semibold text-xs transition-opacity">
                &larr; Return to Dashboard
            </a>
        </div>
    </div>

</div>
@endsection
