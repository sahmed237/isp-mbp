<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full antialiased">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buy Hotspot Wi-Fi Voucher — {{ $companyInfo['company_name'] ?? $site['brand_name'] ?? 'Trustdata Broadband' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">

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
<body class="bg-slate-50 text-slate-900 min-h-full flex flex-col font-sans selection:bg-brand-600/20 selection:text-navy-900">

    @php
        $siteInfo = $site ?? \App\Models\Setting::getWebsiteInfo();
        $defaultGateway = old('payment_method', ($paystackActive ?? false) ? 'paystack' : (($monnifyActive ?? false) ? 'monnify' : (($zainpayActive ?? false) ? 'zainpay' : '')));
    @endphp

    <!-- Top Utility Bar -->
    <div class="bg-navy-950 text-slate-300 text-[11px] border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-2">
            <div class="flex flex-wrap items-center gap-x-5 gap-y-1">
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteInfo['phone']) }}" class="inline-flex items-center gap-1.5 hover:text-white transition-colors font-mono tabular-nums">
                    <svg class="w-3.5 h-3.5 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span>{{ $siteInfo['phone'] }}</span>
                </a>
                <a href="mailto:{{ $siteInfo['email'] }}" class="inline-flex items-center gap-1.5 hover:text-white transition-colors">
                    <svg class="w-3.5 h-3.5 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>{{ $siteInfo['email'] }}</span>
                </a>
            </div>
            <div class="flex items-center gap-4 font-medium">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
                <span class="text-white/20">|</span>
                <a href="{{ route('portal.login') }}" class="hover:text-white transition-colors">Self-Care Portal</a>
                <span class="text-white/20">|</span>
                <a href="{{ route('reseller.apply') }}" class="text-brand-400 hover:text-brand-300 font-semibold transition-colors">Become a Reseller</a>
            </div>
        </div>
    </div>

    <!-- Sticky Commercial Navigation -->
    <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-[72px] flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                <img src="{{ asset('images/trustdata-logo.png') }}" alt="{{ $siteInfo['brand_name'] }}" class="h-10 sm:h-11 w-auto object-contain">
            </a>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('public.hotspot.lookup') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 hover:text-navy-900 text-xs font-bold transition-colors">
                    <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span>Retrieve Voucher</span>
                </a>
                <a href="{{ route('home') }}#request-installation" class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-gradient-to-r from-navy-800 to-brand-600 hover:from-navy-900 hover:to-brand-700 text-white text-xs font-bold shadow-sm transition-all">
                    <span>Home Fibre Plans</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Hero Banner -->
    <section class="relative overflow-hidden bg-gradient-to-br from-navy-950 via-navy-900 to-[#063a3e] text-white">
        <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.04)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.04)_1px,transparent_1px)] bg-[size:44px_44px]"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 text-center space-y-4">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-brand-200">
                <span class="w-2 h-2 rounded-full bg-brand-400 animate-pulse"></span>
                <span>Instant Wi-Fi Hotspot Storefront</span>
            </div>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white">
                Connect in Seconds. Choose Your Wi-Fi Voucher.
            </h1>
            <p class="text-sm sm:text-base text-slate-300 max-w-2xl mx-auto leading-relaxed">
                Pay securely with card or bank transfer and receive your unique 8-digit Wi-Fi PIN immediately on screen and by email.
            </p>
        </div>
    </section>

    <!-- Main Container with Alpine State -->
    <main x-data="{
        selectedPackage: null,
        modalOpen: false,
        phone: '{{ old('customer_phone') }}',
        email: '{{ old('customer_email') }}',
        gateway: '{{ $defaultGateway }}',
        openCheckout(pkg) {
            this.selectedPackage = pkg;
            this.modalOpen = true;
        },
        isValid() {
            const cleanPhone = this.phone.replace(/\D/g, '');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return cleanPhone.length >= 10 && cleanPhone.length <= 15 && emailRegex.test(this.email) && this.gateway;
        }
    }" class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <!-- Flash Messages -->
        @if(session('error'))
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-2">
            <svg class="w-4 h-4 shrink-0 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('error') }}</span>
        </div>
        @endif

        @if(session('info'))
        <div class="mb-6 p-4 rounded-2xl bg-sky-50 border border-sky-200 text-sky-800 text-xs font-semibold flex items-center gap-2">
            <svg class="w-4 h-4 shrink-0 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('info') }}</span>
        </div>
        @endif

        <!-- Packages Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($packages as $package)
            <div class="relative bg-white border {{ $package->is_featured ? 'border-brand-600 ring-2 ring-brand-600/15 shadow-lg' : 'border-slate-200/90 shadow-xs hover:shadow-md hover:border-navy-200' }} rounded-3xl p-6 transition-all flex flex-col justify-between">
                @if($package->is_featured)
                    <div class="absolute -top-3 right-6 px-3 py-1 rounded-full bg-gradient-to-r from-navy-800 to-brand-600 text-white text-[10px] font-bold uppercase tracking-wider shadow-sm">
                        Popular Choice
                    </div>
                @endif

                <div class="space-y-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="inline-flex px-2.5 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-brand-50 text-brand-700 border border-brand-200">
                                Wi-Fi Voucher
                            </span>
                            <h3 class="text-xl font-extrabold text-navy-900 mt-2">{{ $package->name }}</h3>
                        </div>
                        <div class="text-right">
                            <div class="text-2xl font-black text-navy-900 font-mono tabular-nums">
                                {{ $siteInfo['currency_symbol'] }}{{ number_format((float) $package->price, 0) }}
                            </div>
                            <span class="text-[11px] font-medium text-slate-500">
                                Valid {{ $package->validity_period }} {{ $package->validity_period === 1 ? 'Day' : 'Days' }}
                            </span>
                        </div>
                    </div>

                    <!-- Speed Highlight Box -->
                    <div class="grid grid-cols-2 gap-3 p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Download</span>
                            <span class="text-base font-extrabold text-navy-800 font-mono tabular-nums">&darr; {{ $package->formatted_download_speed }}</span>
                        </div>
                        <div class="pl-3 border-l border-slate-200">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Upload</span>
                            <span class="text-base font-extrabold text-brand-600 font-mono tabular-nums">&uarr; {{ $package->formatted_upload_speed }}</span>
                        </div>
                    </div>

                    <!-- Specs List -->
                    <ul class="space-y-2 text-xs text-slate-600">
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-brand-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/></svg>
                            <span><strong>Unlimited Browsing</strong> for the full duration</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-brand-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/></svg>
                            <span>Single <strong>8-Digit Access PIN</strong> (1 device at a time)</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-brand-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/></svg>
                            <span>Instant On-Screen &amp; Email Receipt Delivery</span>
                        </li>
                    </ul>
                </div>

                <!-- Buy Action Button -->
                <div class="pt-6 mt-6 border-t border-slate-100">
                    <button
                        type="button"
                        @click="openCheckout({
                            id: {{ $package->id }},
                            name: '{{ addslashes($package->name) }}',
                            price: '{{ number_format((float) $package->price, 2) }}',
                            validity: '{{ $package->validity_period }} days'
                        })"
                        class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-navy-800 to-brand-600 hover:from-navy-900 hover:to-brand-700 text-white font-bold text-xs shadow-md shadow-navy-800/15 transition-all flex items-center justify-center gap-2"
                    >
                        <span>Buy Access Voucher</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
            </div>
            @empty
            <div class="col-span-full bg-white border border-slate-200 rounded-2xl text-center py-12 text-slate-500 text-sm">
                <p>No active hotspot plans currently available. Please check back shortly.</p>
            </div>
            @endforelse
        </div>

        <!-- How It Works Strip -->
        <div class="mt-14 bg-white border border-slate-200/90 rounded-3xl p-8 shadow-xs">
            <h3 class="text-xs font-extrabold uppercase tracking-widest text-brand-600 text-center mb-6">3 Simple Steps to Get Online</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
                <div class="space-y-2">
                    <div class="w-10 h-10 rounded-full bg-navy-800 text-white font-bold text-sm mx-auto flex items-center justify-center">1</div>
                    <div class="font-bold text-navy-900 text-sm">Select Plan &amp; Pay Online</div>
                    <p class="text-xs text-slate-500">Choose your preferred Wi-Fi voucher plan and pay securely via card or bank transfer.</p>
                </div>
                <div class="space-y-2">
                    <div class="w-10 h-10 rounded-full bg-brand-600 text-white font-bold text-sm mx-auto flex items-center justify-center">2</div>
                    <div class="font-bold text-navy-900 text-sm">Get Your 8-Digit PIN</div>
                    <p class="text-xs text-slate-500">Your unique voucher PIN appears immediately on screen and can be retrieved anytime with your phone number.</p>
                </div>
                <div class="space-y-2">
                    <div class="w-10 h-10 rounded-full bg-navy-700 text-white font-bold text-sm mx-auto flex items-center justify-center">3</div>
                    <div class="font-bold text-navy-900 text-sm">Enter PIN &amp; Browse</div>
                    <p class="text-xs text-slate-500">Connect to our Wi-Fi network, enter your 8-digit PIN on the login page, and start browsing immediately.</p>
                </div>
            </div>
        </div>

        <!-- Checkout Modal -->
        <div
            x-show="modalOpen"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy-950/75 backdrop-blur-sm"
            @keydown.escape.window="modalOpen = false"
        >
            <div
                @click.away="modalOpen = false"
                class="bg-white border border-slate-200 rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-5 text-slate-900"
            >
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h4 class="font-extrabold text-navy-900 text-base">Instant Wi-Fi Checkout</h4>
                        <p class="text-xs text-slate-500 font-medium" x-text="selectedPackage ? selectedPackage.name + ' ({{ $siteInfo['currency_symbol'] }}' + selectedPackage.price + ')' : ''"></p>
                    </div>
                    <button @click="modalOpen = false" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form action="{{ route('public.hotspot.checkout') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="package_id" :value="selectedPackage ? selectedPackage.id : ''">

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Phone Number <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="tel"
                            name="customer_phone"
                            x-model="phone"
                            required
                            placeholder="e.g. 08031234567"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-600/25 focus:border-brand-600"
                        >
                        <p class="text-[10px] text-slate-500 mt-1">Used to look up and recover your voucher PIN anytime.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Email Address <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="email"
                            name="customer_email"
                            x-model="email"
                            required
                            placeholder="your.email@domain.com"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-600/25 focus:border-brand-600"
                        >
                        <p class="text-[10px] text-slate-500 mt-1">Your payment receipt and voucher copy will be sent here.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Select Payment Gateway *</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @if($paystackActive)
                            <label class="relative flex items-center p-3 rounded-xl border cursor-pointer transition-all"
                                   :class="gateway === 'paystack' ? 'bg-brand-50 border-brand-600 text-navy-900' : 'bg-white border-slate-200 text-slate-600 hover:border-slate-300'">
                                <input type="radio" name="payment_method" value="paystack" x-model="gateway" class="sr-only">
                                <div class="flex items-center gap-2">
                                    <span class="w-3.5 h-3.5 rounded-full border flex items-center justify-center shrink-0" :class="gateway === 'paystack' ? 'border-brand-600 bg-brand-600' : 'border-slate-300'">
                                        <span x-show="gateway === 'paystack'" class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                    </span>
                                    <div>
                                        <div class="text-xs font-bold">Paystack</div>
                                        <div class="text-[10px] text-slate-500">Card / USSD / Bank</div>
                                    </div>
                                </div>
                            </label>
                            @endif

                            @if($monnifyActive)
                            <label class="relative flex items-center p-3 rounded-xl border cursor-pointer transition-all"
                                   :class="gateway === 'monnify' ? 'bg-brand-50 border-brand-600 text-navy-900' : 'bg-white border-slate-200 text-slate-600 hover:border-slate-300'">
                                <input type="radio" name="payment_method" value="monnify" x-model="gateway" class="sr-only">
                                <div class="flex items-center gap-2">
                                    <span class="w-3.5 h-3.5 rounded-full border flex items-center justify-center shrink-0" :class="gateway === 'monnify' ? 'border-brand-600 bg-brand-600' : 'border-slate-300'">
                                        <span x-show="gateway === 'monnify'" class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                    </span>
                                    <div>
                                        <div class="text-xs font-bold">Monnify</div>
                                        <div class="text-[10px] text-slate-500">Transfer / Card</div>
                                    </div>
                                </div>
                            </label>
                            @endif

                            @if($zainpayActive ?? false)
                            <label class="relative flex items-center p-3 rounded-xl border cursor-pointer transition-all"
                                   :class="gateway === 'zainpay' ? 'bg-brand-50 border-brand-600 text-navy-900' : 'bg-white border-slate-200 text-slate-600 hover:border-slate-300'">
                                <input type="radio" name="payment_method" value="zainpay" x-model="gateway" class="sr-only">
                                <div class="flex items-center gap-2">
                                    <span class="w-3.5 h-3.5 rounded-full border flex items-center justify-center shrink-0" :class="gateway === 'zainpay' ? 'border-brand-600 bg-brand-600' : 'border-slate-300'">
                                        <span x-show="gateway === 'zainpay'" class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                    </span>
                                    <div>
                                        <div class="text-xs font-bold">Zainpay</div>
                                        <div class="text-[10px] text-slate-500">Bank Transfer / Card</div>
                                    </div>
                                </div>
                            </label>
                            @endif
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 space-y-3">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-500 font-medium">Total Due:</span>
                            <span class="text-base font-extrabold font-mono text-navy-900 tabular-nums" x-text="selectedPackage ? '{{ $siteInfo['currency_symbol'] }}' + selectedPackage.price : ''"></span>
                        </div>

                        <button
                            type="submit"
                            :disabled="!isValid()"
                            class="w-full py-3 px-4 rounded-xl font-bold text-xs transition-all flex items-center justify-center gap-2"
                            :class="isValid() ? 'bg-gradient-to-r from-navy-800 to-brand-600 hover:from-navy-900 hover:to-brand-700 text-white shadow-md cursor-pointer' : 'bg-slate-200 text-slate-400 cursor-not-allowed'"
                        >
                            <span>Proceed to Secure Payment</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-navy-950 text-slate-400 py-8 border-t border-white/10 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3">
            <span>&copy; {{ date('Y') }} {{ $companyInfo['company_name'] ?? $siteInfo['brand_name'] }}. {{ $siteInfo['address'] }}</span>
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Broadband Plans</a>
                <a href="{{ route('reseller.apply') }}" class="hover:text-white transition-colors">Become a Reseller</a>
                <a href="{{ route('portal.login') }}" class="hover:text-white transition-colors">Self-Care Portal</a>
            </div>
        </div>
    </footer>

</body>
</html>
