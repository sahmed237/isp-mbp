<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full antialiased">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Retrieve Wi-Fi Voucher — {{ $companyInfo['company_name'] ?? 'Trustdata Broadband' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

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
                        navy: { 800: '#0a3566', 900: '#072447', 950: '#04172e' },
                        brand: { 50: '#ecfdf5', 200: '#a7f3d0', 500: '#0d9488', 600: '#0e8f55', 700: '#0b7444' }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-900 min-h-full flex flex-col font-sans">

    <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/trustdata-logo.png') }}" alt="{{ $companyInfo['company_name'] ?? 'Trustdata Broadband' }}" class="h-9 w-auto object-contain">
            </a>
            <a href="{{ route('public.hotspot.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-navy-800 hover:text-brand-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Back to Wi-Fi Plans</span>
            </a>
        </div>
    </header>

    <main class="flex-1 max-w-md w-full mx-auto px-4 py-12 flex flex-col items-center justify-center">
        <div class="w-full bg-white border border-slate-200/90 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
            <div class="text-center space-y-2">
                <div class="w-12 h-12 rounded-2xl bg-brand-50 text-brand-600 border border-brand-200 flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <h1 class="text-xl font-extrabold text-navy-900">Find Your Wi-Fi Voucher</h1>
                <p class="text-xs text-slate-500">Enter the phone number used during checkout, or your 8-digit voucher PIN / transaction reference.</p>
            </div>

            @if(session('error'))
            <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                {{ session('error') }}
            </div>
            @endif

            <form action="{{ route('public.hotspot.lookup') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Phone Number, Voucher PIN or Reference</label>
                    <input
                        type="text"
                        name="search"
                        value="{{ old('search') }}"
                        required
                        placeholder="e.g. 08031234567 or 48291034"
                        class="w-full px-3.5 py-3 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-600/25 focus:border-brand-600 font-mono"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-navy-800 to-brand-600 hover:from-navy-900 hover:to-brand-700 text-white font-bold text-xs shadow-md transition-all flex items-center justify-center gap-2"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span>Retrieve Voucher Details</span>
                </button>
            </form>

            <div class="text-center pt-2 border-t border-slate-100">
                <a href="{{ route('public.hotspot.index') }}" class="text-xs font-bold text-brand-600 hover:underline">
                    Need a new voucher? Browse Wi-Fi Plans &rarr;
                </a>
            </div>
        </div>
    </main>

    <footer class="bg-navy-950 text-slate-400 py-6 text-center text-xs">
        <p>&copy; {{ date('Y') }} {{ $companyInfo['company_name'] ?? 'Trustdata Broadband' }}. All rights reserved.</p>
    </footer>

</body>
</html>
