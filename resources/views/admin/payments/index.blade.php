@extends('layouts.app')

@section('title', 'Payments')
@section('page_title', 'Payment Settlements')

@section('content')
<div class="space-y-5">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white tracking-tight">Payment Ledger</h2>
                <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 tabular-nums">
                    {{ number_format($payments->total()) }} Receipts
                </span>
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Cleared gateway settlements, bank transfers, POS terminal receipts, and reseller wallet deposits.</p>
        </div>
    </div>

    <!-- Filters & Search Bar -->
    <div class="bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-3.5 shadow-xs">
        <form method="GET" action="{{ route('payments.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="relative sm:col-span-2">
                <svg class="w-4 h-4 absolute left-3 top-2.5 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search receipt #, gateway reference, or subscriber..." class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80 rounded-xl text-xs text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            </div>

            <div>
                <select name="payment_method" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80 rounded-xl text-xs text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <option value="">All Payment Channels</option>
                    <option value="paystack" {{ ($filters['payment_method'] ?? '') === 'paystack' ? 'selected' : '' }}>Paystack</option>
                    <option value="monnify" {{ ($filters['payment_method'] ?? '') === 'monnify' ? 'selected' : '' }}>Monnify</option>
                    <option value="zainpay" {{ ($filters['payment_method'] ?? '') === 'zainpay' ? 'selected' : '' }}>Zainpay</option>
                    <option value="bank_transfer" {{ ($filters['payment_method'] ?? '') === 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                    <option value="card" {{ ($filters['payment_method'] ?? '') === 'card' ? 'selected' : '' }}>POS / Card Terminal</option>
                    <option value="cash" {{ ($filters['payment_method'] ?? '') === 'cash' ? 'selected' : '' }}>Cash</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white dark:bg-brand-600 dark:hover:bg-brand-500 font-semibold text-xs transition-colors">
                    Apply
                </button>
                <a href="{{ route('payments.index') }}" class="px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 text-xs font-medium transition-colors">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Payments Table -->
    <div class="bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50/80 dark:bg-slate-800/50 border-b border-slate-200/80 dark:border-slate-800 text-[10px] uppercase tracking-wider font-semibold text-slate-400">
                    <tr>
                        <th class="px-5 py-3">Receipt #</th>
                        <th class="px-5 py-3">Account / Payer</th>
                        <th class="px-5 py-3">Allocation</th>
                        <th class="px-5 py-3">Channel</th>
                        <th class="px-5 py-3">Gateway Ref</th>
                        <th class="px-5 py-3">Timestamp</th>
                        <th class="px-5 py-3 text-right">Amount Paid</th>
                        <th class="px-5 py-3 text-right">Receipt</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                    @forelse($payments as $pmt)
                    <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/30 transition-colors">
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <a href="{{ route('payments.show', $pmt) }}" class="font-mono font-semibold text-brand-600 dark:text-brand-400 hover:underline tabular-nums">
                                {{ $pmt->payment_number }}
                            </a>
                        </td>
                        <td class="px-5 py-3.5">
                            @if($pmt->customer)
                                <a href="{{ route('customers.show', $pmt->customer) }}" class="font-semibold text-slate-900 dark:text-slate-100 hover:text-brand-600 dark:hover:text-brand-400">
                                    {{ $pmt->customer->full_name }}
                                </a>
                                <span class="block text-[10px] font-mono text-slate-400 tabular-nums">{{ $pmt->customer->account_number }}</span>
                            @elseif($pmt->reseller)
                                <a href="{{ route('resellers.show', $pmt->reseller) }}" class="font-semibold text-slate-900 dark:text-slate-100 hover:text-emerald-600">
                                    {{ $pmt->reseller->business_name }}
                                </a>
                                <span class="block text-[10px] font-mono text-indigo-500">Agent: {{ $pmt->reseller->reseller_code }}</span>
                            @else
                                <span class="font-semibold text-slate-700 dark:text-slate-200">Self-Service Guest</span>
                                <span class="block text-[10px] text-slate-400">Hotspot Portal</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            @if($pmt->invoice)
                                <a href="{{ route('invoices.show', $pmt->invoice) }}" class="font-mono font-semibold text-slate-700 dark:text-slate-300 hover:underline tabular-nums">
                                    {{ $pmt->invoice->invoice_number }}
                                </a>
                            @elseif($pmt->voucher_id)
                                <span class="text-slate-500 dark:text-slate-400">Wi-Fi Voucher PIN</span>
                            @elseif($pmt->reseller_id)
                                <span class="text-slate-500 dark:text-slate-400">Wallet Funding</span>
                            @else
                                <span class="text-slate-400">Direct Credit</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <span class="inline-flex px-2 py-0.5 rounded-md text-[10px] font-semibold capitalize {{ $pmt->method_badge_class }}">
                                {{ str_replace('_', ' ', $pmt->payment_method) }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 font-mono text-slate-500 dark:text-slate-400 max-w-[160px] truncate tabular-nums" title="{{ $pmt->reference }}">
                            {{ $pmt->reference ?? '—' }}
                        </td>
                        <td class="px-5 py-3.5 text-slate-500 dark:text-slate-400 whitespace-nowrap tabular-nums">
                            {{ $pmt->paid_at?->format('d M Y, H:i') ?? '—' }}
                        </td>
                        <td class="px-5 py-3.5 text-right font-mono font-bold text-emerald-600 dark:text-emerald-400 tabular-nums whitespace-nowrap">
                            ₦{{ number_format((float) $pmt->amount, 2) }}
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <a href="{{ route('payments.print', $pmt) }}" target="_blank" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-900 dark:hover:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors inline-flex" title="Print Receipt">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-12 text-center text-slate-400">
                            No payment records found matching your query.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($payments->hasPages())
        <div class="px-5 py-3 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
            {{ $payments->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
