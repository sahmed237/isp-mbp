<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full antialiased">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wi-Fi Voucher #{{ $voucher->code }} — {{ $companyInfo['company_name'] ?? 'Trustdata Broadband' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Inter"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        navy: { 50: '#eef4fb', 800: '#0a3566', 900: '#072447', 950: '#04172e' },
                        brand: { 50: '#ecfdf5', 200: '#a7f3d0', 500: '#0d9488', 600: '#0e8f55', 700: '#0b7444' }
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; color: black !important; }
            .print-card { border: 2px dashed #000 !important; box-shadow: none !important; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-full flex flex-col font-sans">

    <header class="no-print sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/trustdata-logo.png') }}" alt="{{ $companyInfo['company_name'] ?? 'Trustdata Broadband' }}" class="h-9 w-auto object-contain">
            </a>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('public.hotspot.index') }}" class="text-xs font-bold text-slate-600 hover:text-navy-900 transition">
                    &larr; All Plans
                </a>
                <button onclick="window.print()" class="text-xs font-bold px-3.5 py-2 rounded-xl bg-navy-800 hover:bg-navy-900 text-white flex items-center gap-1.5 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Print Voucher</span>
                </button>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-xl w-full mx-auto px-4 py-8 sm:py-12 flex flex-col items-center justify-center">
        <div class="no-print text-center mb-6 space-y-2">
            <div class="w-12 h-12 rounded-full bg-brand-50 text-brand-600 border border-brand-200 flex items-center justify-center mx-auto">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-navy-900">Payment Confirmed!</h1>
            <p class="text-xs text-slate-500">Your Wi-Fi voucher PIN is active and ready to connect.</p>
        </div>

        <div x-data="{
            copiedCode: false,
            copyText(text) {
                navigator.clipboard.writeText(text);
                this.copiedCode = true;
                setTimeout(() => this.copiedCode = false, 2000);
            }
        }" class="print-card w-full bg-white border border-slate-200/90 rounded-3xl p-6 sm:p-8 shadow-md space-y-6">

            <div class="flex items-start justify-between border-b border-slate-100 pb-5">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-brand-700 bg-brand-50 px-2.5 py-0.5 rounded-full border border-brand-200">
                        Official Wi-Fi Voucher
                    </span>
                    <h2 class="text-lg font-black text-navy-900 mt-1.5">{{ $companyInfo['company_name'] ?? 'Trustdata Broadband' }}</h2>
                    <p class="text-xs text-slate-500 font-medium">{{ $voucher->package->name ?? 'Hotspot Plan' }} &bull; {{ $voucher->duration_formatted }}</p>
                </div>
                <div class="text-right">
                    <span class="text-[11px] text-slate-400">Amount Paid</span>
                    <div class="text-lg font-extrabold font-mono text-brand-600">₦{{ number_format((float) $voucher->price, 2) }}</div>
                </div>
            </div>

            <!-- Big PIN / Code Highlight Area -->
            <div class="bg-navy-950 text-white rounded-2xl p-5 text-center space-y-3">
                <div class="text-[11px] uppercase tracking-wider text-slate-400 font-bold">8-Digit Wi-Fi Access PIN</div>

                <div class="flex items-center justify-center gap-3">
                    <span class="text-3xl sm:text-4xl font-black font-mono tracking-widest text-brand-400 select-all">
                        {{ $voucher->code }}
                    </span>
                    <button
                        type="button"
                        @click="copyText('{{ $voucher->code }}')"
                        class="no-print p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition"
                        title="Copy PIN"
                    >
                        <svg x-show="!copiedCode" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        <span x-show="copiedCode" x-cloak class="text-[10px] font-bold text-brand-300">Copied!</span>
                    </button>
                </div>

                <div class="pt-3 border-t border-white/10 grid grid-cols-2 gap-3 text-left">
                    <div>
                        <span class="text-[10px] text-slate-400 block">Username</span>
                        <span class="text-xs font-mono font-bold text-white select-all">{{ $voucher->username }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 block">Password</span>
                        <span class="text-xs font-mono font-bold text-white select-all">{{ $voucher->password }}</span>
                    </div>
                </div>
            </div>

            <!-- Connection Instructions -->
            <div class="space-y-2.5">
                <div class="flex items-center gap-2 text-xs font-bold text-navy-900">
                    <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/></svg>
                    <span>How to Connect:</span>
                </div>
                <ol class="text-xs text-slate-600 space-y-1.5 list-decimal list-inside bg-slate-50 p-4 rounded-xl border border-slate-200/80">
                    <li>Connect your device to Wi-Fi network: <strong class="text-navy-900 font-mono bg-white px-1.5 py-0.5 rounded border border-slate-200">{{ $hotspotSsid }}</strong></li>
                    <li>Open your browser or tap the Wi-Fi sign-in notification.</li>
                    <li>Enter your <strong>8-Digit PIN</strong> and click <strong>Connect</strong>.</li>
                </ol>
            </div>

            <!-- QR Code -->
            <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl border border-slate-200/80">
                <div class="space-y-1 pr-4">
                    <div class="text-xs font-bold text-navy-900">Quick Scan QR Code</div>
                    <p class="text-[11px] text-slate-500">Scan with your phone camera to copy your voucher PIN instantly.</p>
                </div>
                <div class="p-2 bg-white rounded-xl border border-slate-200 shrink-0">
                    {!! $qrCodeSvg !!}
                </div>
            </div>

            <div class="no-print pt-2 space-y-2">
                <a
                    href="{{ $hotspotLoginUrl }}"
                    target="_blank"
                    class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-navy-800 to-brand-600 hover:from-navy-900 hover:to-brand-700 text-white font-bold text-xs shadow-md transition-all flex items-center justify-center gap-2"
                >
                    <span>Open Wi-Fi Login Page &amp; Connect Now</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
                <button
                    type="button"
                    onclick="window.print()"
                    class="w-full py-2.5 px-4 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs transition-all flex items-center justify-center gap-2"
                >
                    <span>Print or Save Voucher as PDF</span>
                </button>
            </div>

            <div class="border-t border-slate-100 pt-4 text-center">
                <span class="text-[10px] text-slate-400 font-mono">Voucher ID: {{ $voucher->uuid }} &bull; Issued: {{ $voucher->created_at->format('d M Y, H:i') }}</span>
            </div>
        </div>
    </main>

    <footer class="no-print bg-navy-950 text-slate-400 py-6 text-center text-xs">
        <p>&copy; {{ date('Y') }} {{ $companyInfo['company_name'] ?? 'Trustdata Broadband' }}. Need help? Contact customer support.</p>
    </footer>

</body>
</html>
