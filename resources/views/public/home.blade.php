<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $site['brand_name'] }} — {{ $site['tagline'] }}</title>
    <meta name="description" content="{{ $site['hero_subtitle'] }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Inter"', 'system-ui', '-apple-system', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        navy: {
                            50: '#eef4fb',
                            100: '#d7e5f5',
                            200: '#b3ceec',
                            500: '#165293',
                            700: '#0d3f75',
                            800: '#0a3566',
                            900: '#072447',
                            950: '#04172e',
                        },
                        brand: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            200: '#a7f3d0',
                            400: '#34d399',
                            500: '#0d9488',
                            600: '#0e8f55',
                            700: '#0b7444',
                            800: '#095c36',
                        }
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        .tabular-nums { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body
    x-data="{
        mobileNav: false,
        activeTab: 'all',
        selectedPackageId: '{{ old('package_id', '') }}',
        selectedConnectionType: '{{ old('connection_type', 'fibre') }}',
        selectPlanForInstall(pkgId, connType) {
            this.selectedPackageId = String(pkgId);
            const allowed = ['fibre', 'pppoe', 'ptp', 'ptmp', 'dedicated'];
            this.selectedConnectionType = allowed.includes(connType) ? connType : 'fibre';
            const el = document.getElementById('request-installation');
            if (el) {
                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
    }"
    class="bg-white text-slate-900 font-sans selection:bg-brand-600/20 selection:text-navy-900"
>

    <!-- Top Utility Bar -->
    <div class="bg-navy-950 text-slate-300 text-[11px] border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-2">
            <div class="flex flex-wrap items-center gap-x-5 gap-y-1">
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $site['phone']) }}" class="inline-flex items-center gap-1.5 hover:text-white transition-colors font-mono tabular-nums">
                    <svg class="w-3.5 h-3.5 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span>{{ $site['phone'] }}</span>
                </a>
                <a href="mailto:{{ $site['email'] }}" class="inline-flex items-center gap-1.5 hover:text-white transition-colors">
                    <svg class="w-3.5 h-3.5 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>{{ $site['email'] }}</span>
                </a>
                <span class="hidden lg:inline-flex items-center gap-1.5 text-slate-400">
                    <svg class="w-3.5 h-3.5 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span class="truncate max-w-xs">{{ $site['address'] }}</span>
                </span>
            </div>

            <div class="flex items-center gap-4 font-medium">
                <a href="{{ route('portal.login') }}" class="hover:text-white transition-colors">Self-Care Portal</a>
                <span class="text-white/20">|</span>
                <a href="{{ route('reseller.login') }}" class="hover:text-white transition-colors">Reseller Login</a>
                <span class="text-white/20">|</span>
                <a href="{{ route('login') }}" class="text-brand-400 hover:text-brand-300 font-semibold transition-colors">Staff Admin</a>
            </div>
        </div>
    </div>

    <!-- Sticky Commercial Navigation -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-[72px] flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                <img src="{{ asset('images/trustdata-logo.png') }}" alt="{{ $site['brand_name'] }}" class="h-10 sm:h-11 w-auto object-contain">
            </a>

            <nav class="hidden lg:flex items-center gap-7 text-sm font-semibold text-slate-700">
                <a href="#plans" class="hover:text-navy-800 transition-colors">Broadband Plans</a>
                <a href="#technologies" class="hover:text-navy-800 transition-colors">Technologies</a>
                <a href="{{ route('public.hotspot.index') }}" class="hover:text-navy-800 transition-colors">Hotspot Vouchers</a>
                <a href="#reseller" class="hover:text-navy-800 transition-colors">Become a Reseller</a>
                <a href="#request-installation" class="hover:text-navy-800 transition-colors">Coverage &amp; Install</a>
            </nav>

            <div class="hidden sm:flex items-center gap-2.5">
                <a href="{{ route('public.hotspot.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-navy-800/20 text-navy-800 hover:bg-navy-50 text-xs font-bold transition-colors">
                    <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/></svg>
                    <span>Buy Wi-Fi Voucher</span>
                </a>
                <a href="#request-installation" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-gradient-to-r from-navy-800 to-brand-600 hover:from-navy-900 hover:to-brand-700 text-white text-xs font-bold shadow-md shadow-navy-800/20 transition-all">
                    <span>Request Installation</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button type="button" @click="mobileNav = !mobileNav" class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50">
                <svg x-show="!mobileNav" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="mobileNav" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Mobile Drawer -->
        <div x-show="mobileNav" x-cloak x-transition class="lg:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-3 text-sm font-semibold text-slate-700">
            <a href="#plans" @click="mobileNav = false" class="block py-1.5">Broadband Plans</a>
            <a href="#technologies" @click="mobileNav = false" class="block py-1.5">Technologies</a>
            <a href="{{ route('public.hotspot.index') }}" class="block py-1.5">Buy Wi-Fi Voucher</a>
            <a href="{{ route('reseller.apply') }}" class="block py-1.5">Become a Reseller</a>
            <a href="#request-installation" @click="mobileNav = false" class="block py-2 px-4 rounded-xl bg-navy-800 text-white text-center">Request Installation</a>
        </div>
    </header>

    <!-- Hero Section (Spectranet x Trustdata Broadband Remix) -->
    <section class="relative overflow-hidden bg-gradient-to-br from-navy-950 via-navy-900 to-[#063a3e] text-white">
        <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.04)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.04)_1px,transparent_1px)] bg-[size:44px_44px]"></div>
        <div class="absolute -top-24 -right-24 w-[32rem] h-[32rem] rounded-full bg-brand-600/20 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-24 w-[28rem] h-[28rem] rounded-full bg-cyan-500/15 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Left Copy -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-brand-200">
                        <span class="w-2 h-2 rounded-full bg-brand-400 animate-pulse"></span>
                        <span>{{ $site['tagline'] }}</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl xl:text-[54px] font-extrabold tracking-tight leading-[1.08] text-white">
                        {{ $site['hero_title'] }}
                    </h1>

                    <p class="text-base sm:text-lg text-slate-300 max-w-2xl leading-relaxed">
                        {{ $site['hero_subtitle'] }}
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <a href="#plans" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-brand-600 hover:bg-brand-500 text-white font-bold text-sm shadow-lg shadow-brand-600/30 transition-all">
                            <span>View Broadband Plans</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"/></svg>
                        </a>
                        <a href="#request-installation" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-white text-navy-900 hover:bg-slate-100 font-bold text-sm shadow-lg transition-all">
                            <span>Request Installation</span>
                        </a>
                        <a href="{{ route('reseller.apply') }}" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-xl bg-white/10 hover:bg-white/15 border border-white/20 text-white font-semibold text-sm transition-all">
                            <span>Become a Reseller</span>
                        </a>
                    </div>

                    <!-- Trust Metrics Bar -->
                    <div class="grid grid-cols-3 gap-4 pt-6 border-t border-white/10 max-w-xl">
                        <div>
                            <div class="text-2xl sm:text-3xl font-extrabold text-white tabular-nums">99.9%</div>
                            <div class="text-xs text-slate-400 mt-0.5">Core Backbone SLA</div>
                        </div>
                        <div>
                            <div class="text-2xl sm:text-3xl font-extrabold text-brand-400 tabular-nums">Unlimited</div>
                            <div class="text-xs text-slate-400 mt-0.5">True Uncapped Fibre</div>
                        </div>
                        <div>
                            <div class="text-2xl sm:text-3xl font-extrabold text-white tabular-nums">24/7</div>
                            <div class="text-xs text-slate-400 mt-0.5">Local NOC Monitoring</div>
                        </div>
                    </div>
                </div>

                <!-- Right Interactive Service Hub Card -->
                <div class="lg:col-span-5">
                    <div class="rounded-3xl bg-white/10 backdrop-blur-xl border border-white/15 p-6 sm:p-7 shadow-2xl space-y-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-[11px] font-mono uppercase tracking-wider text-brand-300 font-semibold">Quick Self-Service Hub</span>
                                <h2 class="text-lg font-bold text-white mt-0.5">Get Connected in Minutes</h2>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-brand-600/30 text-brand-200 border border-brand-400/30">Live Network</span>
                        </div>

                        <div class="space-y-3">
                            <a href="#request-installation" @click="selectedConnectionType = 'fibre'" class="flex items-center justify-between p-4 rounded-2xl bg-navy-950/60 hover:bg-navy-950/90 border border-white/10 hover:border-brand-400/50 transition-all group">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-10 h-10 rounded-xl bg-brand-600/20 text-brand-400 flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-white group-hover:text-brand-300">Home &amp; Office Fibre (FTTH)</div>
                                        <div class="text-xs text-slate-400">Ultra-fast symmetric fibre optics to your doorstep</div>
                                    </div>
                                </div>
                                <svg class="w-4 h-4 text-slate-400 group-hover:text-white group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>

                            <a href="#request-installation" @click="selectedConnectionType = 'pppoe'" class="flex items-center justify-between p-4 rounded-2xl bg-navy-950/60 hover:bg-navy-950/90 border border-white/10 hover:border-brand-400/50 transition-all group">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-10 h-10 rounded-xl bg-sky-500/20 text-sky-400 flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2"/></svg>
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-white group-hover:text-sky-300">PPPoE &amp; Wireless Broadband</div>
                                        <div class="text-xs text-slate-400">Dedicated CPE &amp; Fiber-on-Air estates deployment</div>
                                    </div>
                                </div>
                                <svg class="w-4 h-4 text-slate-400 group-hover:text-white group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>

                            <a href="{{ route('public.hotspot.index') }}" class="flex items-center justify-between p-4 rounded-2xl bg-navy-950/60 hover:bg-navy-950/90 border border-white/10 hover:border-brand-400/50 transition-all group">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-10 h-10 rounded-xl bg-amber-500/20 text-amber-400 flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/></svg>
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-white group-hover:text-amber-300">Instant Wi-Fi Hotspot Voucher</div>
                                        <div class="text-xs text-slate-400">Pay online &amp; get an 8-digit Wi-Fi PIN immediately</div>
                                    </div>
                                </div>
                                <svg class="w-4 h-4 text-slate-400 group-hover:text-white group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>

                            <a href="{{ route('reseller.apply') }}" class="flex items-center justify-between p-4 rounded-2xl bg-brand-600/20 hover:bg-brand-600/30 border border-brand-400/30 transition-all group">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-10 h-10 rounded-xl bg-brand-600 text-white flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-white">Apply as a Voucher Reseller</div>
                                        <div class="text-xs text-brand-200">Earn wholesale margins selling Wi-Fi vouchers</div>
                                    </div>
                                </div>
                                <svg class="w-4 h-4 text-brand-200 group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Plans & Pricing Section (Live from Database) -->
    <section id="plans" class="py-16 lg:py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div class="max-w-2xl space-y-2">
                    <span class="text-xs font-bold uppercase tracking-widest text-brand-600">Unlimited Broadband &amp; Wi-Fi Plans</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-navy-900">
                        Transparent Speeds. Zero Hidden Caps.
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600">
                        Choose from Home Fibre, PPPoE broadband, wireless estates, dedicated enterprise links, or instant pay-as-you-go Wi-Fi vouchers.
                    </p>
                </div>

                <!-- Interactive Filter Tabs -->
                <div class="flex flex-wrap items-center gap-1.5 bg-white p-1.5 rounded-2xl border border-slate-200 shadow-xs text-xs font-bold">
                    <button type="button" @click="activeTab = 'all'" :class="activeTab === 'all' ? 'bg-navy-800 text-white shadow-xs' : 'text-slate-600 hover:text-navy-900'" class="px-3.5 py-2 rounded-xl transition-all">All Plans</button>
                    <button type="button" @click="activeTab = 'fibre'" :class="activeTab === 'fibre' ? 'bg-navy-800 text-white shadow-xs' : 'text-slate-600 hover:text-navy-900'" class="px-3.5 py-2 rounded-xl transition-all">Fibre (FTTH)</button>
                    <button type="button" @click="activeTab = 'pppoe'" :class="activeTab === 'pppoe' ? 'bg-navy-800 text-white shadow-xs' : 'text-slate-600 hover:text-navy-900'" class="px-3.5 py-2 rounded-xl transition-all">PPPoE</button>
                    <button type="button" @click="activeTab = 'wireless'" :class="activeTab === 'wireless' ? 'bg-navy-800 text-white shadow-xs' : 'text-slate-600 hover:text-navy-900'" class="px-3.5 py-2 rounded-xl transition-all">Wireless / Dedicated</button>
                    <button type="button" @click="activeTab = 'hotspot'" :class="activeTab === 'hotspot' ? 'bg-brand-600 text-white shadow-xs' : 'text-slate-600 hover:text-navy-900'" class="px-3.5 py-2 rounded-xl transition-all">Hotspot Vouchers</button>
                </div>
            </div>

            <!-- Plans Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($packages as $pkg)
                    @php
                        $tabGroup = match ($pkg->connection_type) {
                            'fibre' => 'fibre',
                            'pppoe' => 'pppoe',
                            'hotspot' => 'hotspot',
                            default => 'wireless',
                        };
                    @endphp
                    <div
                        x-show="activeTab === 'all' || activeTab === '{{ $tabGroup }}'"
                        x-transition
                        class="relative bg-white rounded-3xl p-6 border {{ $pkg->is_featured ? 'border-brand-600 ring-2 ring-brand-600/15 shadow-lg' : 'border-slate-200/90 shadow-xs hover:shadow-md hover:border-navy-200' }} transition-all flex flex-col justify-between"
                    >
                        @if($pkg->is_featured)
                            <div class="absolute -top-3 right-6 px-3 py-1 rounded-full bg-gradient-to-r from-navy-800 to-brand-600 text-white text-[10px] font-bold uppercase tracking-wider shadow-sm">
                                Most Popular
                            </div>
                        @endif

                        <div class="space-y-5">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider {{ $pkg->connection_type === 'hotspot' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-navy-50 text-navy-800 border border-navy-100' }}">
                                        {{ strtoupper($pkg->connection_type) }}
                                    </span>
                                    <h3 class="mt-2 text-xl font-extrabold text-navy-900">{{ $pkg->name }}</h3>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-black text-navy-900 font-mono tabular-nums">
                                        {{ $site['currency_symbol'] }}{{ number_format((float) $pkg->price, 0) }}
                                    </div>
                                    <div class="text-[11px] font-medium text-slate-500">
                                        / {{ $pkg->validity_period }} {{ $pkg->validity_period === 1 ? 'Day' : 'Days' }}
                                    </div>
                                </div>
                            </div>

                            <p class="text-xs text-slate-500 leading-relaxed min-h-[34px]">
                                {{ $pkg->description ?? 'Unlimited high-speed broadband engineered for streaming, remote work, and reliable multi-device access.' }}
                            </p>

                            <!-- Speed Highlight Box -->
                            <div class="grid grid-cols-2 gap-3 p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                                <div>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Download</span>
                                    <span class="text-base font-extrabold text-navy-800 font-mono tabular-nums">&darr; {{ $pkg->formatted_download_speed }}</span>
                                </div>
                                <div class="pl-3 border-l border-slate-200">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Upload</span>
                                    <span class="text-base font-extrabold text-brand-600 font-mono tabular-nums">&uarr; {{ $pkg->formatted_upload_speed }}</span>
                                </div>
                            </div>

                            <!-- Feature Bullets -->
                            <ul class="space-y-2 text-xs text-slate-600">
                                <li class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-brand-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/></svg>
                                    <span>Unlimited Data Volume &bull; {{ ucfirst($pkg->billing_cycle) }} Cycle</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-brand-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/></svg>
                                    <span>
                                        @if((float) $pkg->installation_fee > 0)
                                            Setup Fee: {{ $site['currency_symbol'] }}{{ number_format((float) $pkg->installation_fee, 0) }} (One-time)
                                        @else
                                            Instant Provisioning &bull; Zero Hidden Charges
                                        @endif
                                    </span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-brand-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/></svg>
                                    <span>24/7 Local NOC Support &amp; Self-Care Portal</span>
                                </li>
                            </ul>
                        </div>

                        <div class="pt-6 mt-6 border-t border-slate-100">
                            @if($pkg->connection_type === 'hotspot')
                                <a href="{{ route('public.hotspot.index') }}" class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs transition-colors">
                                    <span>Buy Wi-Fi Voucher PIN</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>
                            @else
                                <button
                                    type="button"
                                    @click="selectPlanForInstall({{ $pkg->id }}, '{{ $pkg->connection_type }}')"
                                    class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl {{ $pkg->is_featured ? 'bg-gradient-to-r from-navy-800 to-brand-600 text-white shadow-md shadow-navy-800/20' : 'bg-navy-900 hover:bg-navy-800 text-white' }} font-bold text-xs transition-all"
                                >
                                    <span>Request Installation</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </button>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500 text-sm">
                        Broadband service plans are being updated. Please submit an installation inquiry below for a custom quote.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Technologies & Coverage Section -->
    <section id="technologies" class="py-16 lg:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-2xl mx-auto space-y-2">
                <span class="text-xs font-bold uppercase tracking-widest text-brand-600">Carrier-Grade Infrastructure</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-navy-900">
                    Multiple Access Technologies. One Reliable Network.
                </h2>
                <p class="text-sm sm:text-base text-slate-600">
                    Whether you are in a fibre-ready estate, commercial hub, or remote site, our engineers deploy the optimal last-mile link for your location.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="w-11 h-11 rounded-2xl bg-navy-800 text-white flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-navy-900">Home &amp; Estate Fibre (FTTH)</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Direct GPON optical fibre termination for 4K streaming, cloud gaming, and zero-jitter video conferencing.</p>
                </div>

                <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="w-11 h-11 rounded-2xl bg-brand-600 text-white flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-navy-900">PPPoE &amp; Fiber-on-Air</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">High-capacity PtMP wireless sectors and PPPoE subscriber routers with automated instant renewals.</p>
                </div>

                <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="w-11 h-11 rounded-2xl bg-navy-700 text-white flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-navy-900">Enterprise Dedicated Links</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Guaranteed 1:1 CIR bandwidth, static public IPv4 blocks, PtP backhauls, and priority corporate SLA.</p>
                </div>

                <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="w-11 h-11 rounded-2xl bg-emerald-600 text-white flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-navy-900">Public Hotspot Wi-Fi Zones</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Connect instantly across campuses, estates, and plazas using 8-digit Wi-Fi voucher PINs.</p>
                </div>
            </div>

            <!-- Active Coverage Strip -->
            <div class="rounded-3xl bg-navy-50 border border-navy-100 p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-1.5">
                    <span class="text-xs font-bold uppercase tracking-wider text-brand-600">Active Service Footprint</span>
                    <h3 class="text-xl font-extrabold text-navy-900">{{ $site['coverage_areas'] }}</h3>
                    @if($branches->isNotEmpty())
                        <div class="flex flex-wrap items-center gap-2 pt-1">
                            @foreach($branches as $branch)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-navy-100 text-xs font-semibold text-navy-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-600"></span>
                                    {{ $branch->name }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
                <a href="#request-installation" class="shrink-0 inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-navy-800 hover:bg-navy-900 text-white font-bold text-xs transition-colors">
                    <span>Check My Address</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Become a Voucher Reseller Partner Banner -->
    <section id="reseller" class="py-16 bg-gradient-to-r from-navy-900 via-navy-800 to-brand-700 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 space-y-4">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-bold text-brand-200 uppercase tracking-wider">
                        Partner &amp; Merchant Program
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                        Become a Certified Wi-Fi Voucher Reseller &amp; Earn Daily Income.
                    </h2>
                    <p class="text-sm sm:text-base text-slate-200 max-w-2xl leading-relaxed">
                        Own a shop, cybercafe, campus kiosk, or estate business? Join our reseller network to purchase wholesale Wi-Fi voucher batches from your prepaid wallet, print thermal or A4 cards instantly, and serve customers in your area.
                    </p>
                </div>
                <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-3">
                    <a href="{{ route('reseller.apply') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-white text-navy-900 hover:bg-slate-100 font-extrabold text-sm shadow-lg transition-all">
                        <span>Apply to Become a Reseller</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    <a href="{{ route('reseller.login') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 text-white font-bold text-sm transition-all">
                        <span>Existing Agent Portal Sign In</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Request Installation Form Section -->
    <section id="request-installation" class="py-16 lg:py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

                <!-- Left: Deployment Steps + Dynamic Contact Info -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="space-y-2">
                        <span class="text-xs font-bold uppercase tracking-widest text-brand-600">Fast Onboarding</span>
                        <h2 class="text-3xl font-extrabold tracking-tight text-navy-900">
                            Request Fibre, PPPoE or Wireless Installation
                        </h2>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Complete the form and our field engineering team will verify coverage at your address, schedule your installation, and activate your account.
                        </p>
                    </div>

                    <!-- 3 Steps -->
                    <div class="space-y-4">
                        <div class="flex items-start gap-3.5">
                            <div class="w-8 h-8 rounded-full bg-navy-800 text-white text-xs font-bold flex items-center justify-center shrink-0">1</div>
                            <div>
                                <h3 class="text-sm font-bold text-navy-900">Submit Your Location &amp; Plan</h3>
                                <p class="text-xs text-slate-600 mt-0.5">Pick your preferred speed tier and enter your installation street/estate address.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3.5">
                            <div class="w-8 h-8 rounded-full bg-brand-600 text-white text-xs font-bold flex items-center justify-center shrink-0">2</div>
                            <div>
                                <h3 class="text-sm font-bold text-navy-900">Coverage Check &amp; Scheduling</h3>
                                <p class="text-xs text-slate-600 mt-0.5">Our engineers confirm fibre box or wireless sector line-of-sight and call you to confirm timing.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3.5">
                            <div class="w-8 h-8 rounded-full bg-navy-700 text-white text-xs font-bold flex items-center justify-center shrink-0">3</div>
                            <div>
                                <h3 class="text-sm font-bold text-navy-900">Installation &amp; Instant Activation</h3>
                                <p class="text-xs text-slate-600 mt-0.5">We mount your ONT/CPE router, verify full speed, and hand over your Self-Care Portal credentials.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Dynamic Contact Card (from Admin Settings) -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs space-y-3.5 text-xs">
                        <div class="text-xs font-bold uppercase tracking-wider text-navy-800">Direct Sales &amp; Support Desk</div>
                        <div class="flex items-start gap-3">
                            <svg class="w-4 h-4 text-brand-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="text-slate-700">{{ $site['address'] }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-brand-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span class="font-mono font-semibold text-navy-900">{{ $site['phone'] }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-brand-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span class="text-slate-700">{{ $site['email'] }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-brand-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span class="text-slate-600">{{ $site['office_hours'] }}</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Installation Request Form -->
                <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-8 shadow-sm">
                    @if(session('installation_success'))
                        @php $req = session('installation_success'); @endphp
                        <div class="mb-6 p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 space-y-2">
                            <div class="flex items-center gap-2 font-extrabold text-sm text-emerald-800">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Installation Request Received!</span>
                            </div>
                            <p class="text-xs text-emerald-800/90">
                                Thank you, <strong>{{ $req['name'] }}</strong>. Your <strong>{{ $req['connection_type'] }}</strong> request ({{ $req['plan'] }}) has been logged with reference <span class="font-mono font-bold bg-white px-2 py-0.5 rounded border border-emerald-200">{{ $req['reference'] }}</span>. Our deployment team will contact you shortly.
                            </p>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
                            @foreach($errors->all() as $error)
                                <div>&bull; {{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('public.installation.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="full_name" class="block text-xs font-bold text-slate-700 mb-1.5">Full Name *</label>
                                <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" required placeholder="e.g. Ibrahim Musa" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-brand-600/25 focus:border-brand-600">
                            </div>
                            <div>
                                <label for="phone" class="block text-xs font-bold text-slate-700 mb-1.5">Phone / WhatsApp Number *</label>
                                <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required placeholder="e.g. 0803 000 0000" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-brand-600/25 focus:border-brand-600">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email Address</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-brand-600/25 focus:border-brand-600">
                            </div>
                            <div>
                                <label for="customer_type" class="block text-xs font-bold text-slate-700 mb-1.5">Account Type *</label>
                                <select id="customer_type" name="customer_type" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand-600/25 focus:border-brand-600">
                                    <option value="individual" {{ old('customer_type', 'individual') === 'individual' ? 'selected' : '' }}>Home / Individual</option>
                                    <option value="corporate" {{ old('customer_type') === 'corporate' ? 'selected' : '' }}>Business / Corporate</option>
                                    <option value="government" {{ old('customer_type') === 'government' ? 'selected' : '' }}>Government / Institution</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="connection_type" class="block text-xs font-bold text-slate-700 mb-1.5">Service Technology *</label>
                                <select id="connection_type" name="connection_type" x-model="selectedConnectionType" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand-600/25 focus:border-brand-600">
                                    <option value="fibre">Fibre Optics (FTTH)</option>
                                    <option value="pppoe">PPPoE Broadband</option>
                                    <option value="ptmp">Wireless Broadband (PtMP)</option>
                                    <option value="ptp">Point-to-Point Radio Link (PtP)</option>
                                    <option value="dedicated">Dedicated Leased Line (Enterprise)</option>
                                </select>
                            </div>
                            <div>
                                <label for="package_id" class="block text-xs font-bold text-slate-700 mb-1.5">Preferred Broadband Plan</label>
                                <select id="package_id" name="package_id" x-model="selectedPackageId" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand-600/25 focus:border-brand-600">
                                    <option value="">Let an engineer recommend a plan</option>
                                    @foreach($broadbandPackages as $pkg)
                                        <option value="{{ $pkg->id }}">
                                            {{ $pkg->name }} ({{ $pkg->formatted_download_speed }} — {{ $site['currency_symbol'] }}{{ number_format((float) $pkg->price, 0) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label for="company_name" class="block text-xs font-bold text-slate-700 mb-1.5">Company / Estate</label>
                                <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}" placeholder="Optional" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-brand-600/25 focus:border-brand-600">
                            </div>
                            <div>
                                <label for="city" class="block text-xs font-bold text-slate-700 mb-1.5">City / District *</label>
                                <input type="text" id="city" name="city" value="{{ old('city') }}" required placeholder="e.g. Wuse II, Abuja" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-brand-600/25 focus:border-brand-600">
                            </div>
                            <div>
                                <label for="state" class="block text-xs font-bold text-slate-700 mb-1.5">State *</label>
                                <input type="text" id="state" name="state" value="{{ old('state') }}" required placeholder="e.g. FCT Abuja" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-brand-600/25 focus:border-brand-600">
                            </div>
                        </div>

                        <div>
                            <label for="installation_address" class="block text-xs font-bold text-slate-700 mb-1.5">Full Installation Address *</label>
                            <textarea id="installation_address" name="installation_address" rows="2" required placeholder="House/Plot number, Street name, Estate, Nearest Landmark..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-brand-600/25 focus:border-brand-600">{{ old('installation_address') }}</textarea>
                        </div>

                        <div>
                            <label for="notes" class="block text-xs font-bold text-slate-700 mb-1.5">Additional Notes (Optional)</label>
                            <input type="text" id="notes" name="notes" value="{{ old('notes') }}" placeholder="Preferred installation date, number of devices, or special requirements..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-brand-600/25 focus:border-brand-600">
                        </div>

                        <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-gradient-to-r from-navy-800 to-brand-600 hover:from-navy-900 hover:to-brand-700 text-white font-extrabold text-sm shadow-lg shadow-navy-800/20 transition-all flex items-center justify-center gap-2">
                            <span>Submit Installation Request</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </section>

    <!-- Enterprise Footer -->
    <footer class="bg-navy-950 text-slate-300 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                <div class="space-y-4">
                    <div class="inline-flex bg-white px-3.5 py-2 rounded-xl">
                        <img src="{{ asset('images/trustdata-logo.png') }}" alt="{{ $site['brand_name'] }}" class="h-9 w-auto object-contain">
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        {{ $site['tagline'] }}. Engineered for residential estates, corporate enterprises, and public Wi-Fi hotspot networks.
                    </p>
                </div>

                <div class="space-y-3 text-xs">
                    <h4 class="font-bold uppercase tracking-wider text-white">Broadband Services</h4>
                    <ul class="space-y-2 text-slate-400">
                        <li><a href="#plans" @click="activeTab = 'fibre'" class="hover:text-white transition-colors">Home &amp; Estate Fibre (FTTH)</a></li>
                        <li><a href="#plans" @click="activeTab = 'pppoe'" class="hover:text-white transition-colors">PPPoE Broadband</a></li>
                        <li><a href="#plans" @click="activeTab = 'wireless'" class="hover:text-white transition-colors">Wireless PtP / PtMP Links</a></li>
                        <li><a href="{{ route('public.hotspot.index') }}" class="hover:text-white transition-colors">Buy Wi-Fi Hotspot Voucher</a></li>
                    </ul>
                </div>

                <div class="space-y-3 text-xs">
                    <h4 class="font-bold uppercase tracking-wider text-white">Customer &amp; Partner Portals</h4>
                    <ul class="space-y-2 text-slate-400">
                        <li><a href="{{ route('portal.login') }}" class="hover:text-white transition-colors">Subscriber Self-Care Portal</a></li>
                        <li><a href="{{ route('reseller.apply') }}" class="hover:text-white transition-colors">Apply as a Voucher Reseller</a></li>
                        <li><a href="{{ route('reseller.login') }}" class="hover:text-white transition-colors">Reseller Agent Portal</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-brand-400 transition-colors">Staff Admin Console</a></li>
                    </ul>
                </div>

                <div class="space-y-3 text-xs">
                    <h4 class="font-bold uppercase tracking-wider text-white">Contact &amp; Office</h4>
                    <ul class="space-y-2 text-slate-400">
                        <li>{{ $site['address'] }}</li>
                        <li class="font-mono text-slate-200">{{ $site['phone'] }}</li>
                        <li>{{ $site['email'] }}</li>
                        <li class="text-slate-500">{{ $site['office_hours'] }}</li>
                    </ul>
                    @if($site['facebook_url'] || $site['twitter_url'] || $site['instagram_url'] || $site['linkedin_url'])
                        <div class="flex items-center gap-3 pt-2">
                            @if($site['facebook_url'])<a href="{{ $site['facebook_url'] }}" target="_blank" rel="noopener" class="text-slate-400 hover:text-white">Facebook</a>@endif
                            @if($site['twitter_url'])<a href="{{ $site['twitter_url'] }}" target="_blank" rel="noopener" class="text-slate-400 hover:text-white">X</a>@endif
                            @if($site['instagram_url'])<a href="{{ $site['instagram_url'] }}" target="_blank" rel="noopener" class="text-slate-400 hover:text-white">Instagram</a>@endif
                            @if($site['linkedin_url'])<a href="{{ $site['linkedin_url'] }}" target="_blank" rel="noopener" class="text-slate-400 hover:text-white">LinkedIn</a>@endif
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px] text-slate-500">
                <span>&copy; {{ date('Y') }} {{ $site['brand_name'] }}. All rights reserved.</span>
                <span>Powered by Trustdata Broadband Operations Platform</span>
            </div>
        </div>
    </footer>

</body>
</html>
