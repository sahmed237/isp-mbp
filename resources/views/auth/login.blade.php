<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign In — {{ config('app.name', 'ISP-MBP') }}</title>

    <script>
        (function () {
            const saved = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (!saved && prefersDark)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Inter"', 'system-ui', '-apple-system', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        brand: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            200: '#a7f3d0',
                            300: '#6ee7b7',
                            400: '#34d399',
                            500: '#0d9488',
                            600: '#0e8f55',
                            700: '#0b7444',
                            800: '#0a3566',
                            900: '#072447',
                            950: '#04172e',
                        }
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body
    x-data="{
        darkMode: document.documentElement.classList.contains('dark'),
        showPassword: false,
        submitting: false,
        toggleTheme() {
            this.darkMode = !this.darkMode;
            localStorage.setItem('theme', this.darkMode ? 'dark' : 'light');
            document.documentElement.classList.toggle('dark', this.darkMode);
        }
    }"
    class="h-full bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 selection:bg-brand-500/20 selection:text-brand-600 dark:selection:text-brand-300"
>
    <div class="min-h-full grid grid-cols-1 lg:grid-cols-12">

        <!-- Left Showcase Column: Enterprise NOC Branding -->
        <div class="hidden lg:flex lg:col-span-7 relative overflow-hidden bg-gradient-to-br from-[#04172e] via-[#072447] to-[#063a3e] text-white flex-col justify-between p-12 xl:p-16 border-r border-slate-800/80">
            <!-- Subtle Architectural Grid & Ambient Glow -->
            <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(148,163,184,0.06)_1px,transparent_1px),linear-gradient(to_bottom,rgba(148,163,184,0.06)_1px,transparent_1px)] bg-[size:36px_36px]"></div>
            <div class="absolute -top-32 -left-24 w-[28rem] h-[28rem] rounded-full bg-brand-600/20 blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-0 right-0 w-[26rem] h-[26rem] rounded-full bg-cyan-500/10 blur-3xl pointer-events-none"></div>

            <!-- Top Brand Header -->
            <div class="relative z-10 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-3.5 group">
                    <div class="bg-white rounded-xl px-3.5 py-2 shadow-lg">
                        <img src="{{ asset('images/trustdata-logo.png') }}" alt="Trustdata Broadband" class="h-8 w-auto object-contain">
                    </div>
                    <div>
                        <span class="text-xs font-bold tracking-tight text-white block leading-none">ISP-MBP Portal</span>
                        <span class="text-[10px] font-mono text-brand-300 tracking-wide">OPERATIONS CONTROL</span>
                    </div>
                </a>

                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/25 text-[11px] font-semibold text-emerald-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>AAA &amp; Core Systems Operational</span>
                </div>
            </div>

            <!-- Center Value Proposition & Telemetry Preview -->
            <div class="relative z-10 max-w-xl space-y-8 my-auto py-12">
                <div class="space-y-4">
                    <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-brand-400">
                        Carrier-Grade BSS / OSS Control Plane
                    </span>
                    <h1 class="text-3xl xl:text-4xl font-extrabold tracking-tight text-white leading-[1.18]">
                        Unified subscriber lifecycle, automated billing, and real-time RADIUS AAA.
                    </h1>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Manage Fibre FTTH, PPPoE broadband, wireless backhauls, MikroTik RouterOS gateways, and multi-branch revenue reconciliation from a single audited console.
                    </p>
                </div>

                <!-- Feature Matrix Cards -->
                <div class="grid grid-cols-2 gap-4 pt-2">
                    <div class="p-4 rounded-xl bg-slate-900/80 border border-slate-800/90 backdrop-blur-sm space-y-1.5">
                        <div class="flex items-center gap-2 text-xs font-semibold text-white">
                            <svg class="w-4 h-4 text-brand-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                            <span>FreeRADIUS &amp; RouterOS</span>
                        </div>
                        <p class="text-xs text-slate-400 leading-relaxed">Automated PPPoE &amp; Hotspot provisioning, dynamic queues, and interim session accounting.</p>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-900/80 border border-slate-800/90 backdrop-blur-sm space-y-1.5">
                        <div class="flex items-center gap-2 text-xs font-semibold text-white">
                            <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <span>Tenant Isolation &amp; Audit</span>
                        </div>
                        <p class="text-xs text-slate-400 leading-relaxed">Granular RBAC enforcement with immutable append-only security and billing ledgers.</p>
                    </div>
                </div>
            </div>

            <!-- Bottom Compliance Footer -->
            <div class="relative z-10 flex items-center justify-between text-xs text-slate-500 border-t border-slate-800/80 pt-6">
                <span>&copy; {{ date('Y') }} {{ config('app.name', 'ISP Management Platform') }}</span>
                <div class="flex items-center gap-4 font-mono text-[11px]">
                    <span>RBAC ENFORCED</span>
                    <span>&bull;</span>
                    <span>TLS / SESSION GUARD</span>
                </div>
            </div>
        </div>

        <!-- Right Authentication Form Column -->
        <div class="lg:col-span-5 flex flex-col justify-between p-6 sm:p-10 xl:p-14 bg-white dark:bg-slate-950">
            <!-- Top Mobile Header & Theme Toggle -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5 lg:invisible">
                    <div class="w-9 h-9 rounded-xl bg-brand-600 flex items-center justify-center text-white shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <span class="font-bold text-sm tracking-tight text-slate-900 dark:text-white">ISP-MBP Portal</span>
                </div>

                <button
                    type="button"
                    @click="toggleTheme()"
                    class="p-2 rounded-lg border border-slate-200 dark:border-slate-800 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900 transition-colors"
                    title="Toggle appearance"
                >
                    <svg x-show="!darkMode" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    <svg x-show="darkMode" x-cloak class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>
            </div>

            <!-- Sign-In Form Container -->
            <div class="w-full max-w-sm mx-auto my-auto py-8 space-y-7">
                <div class="space-y-1.5">
                    <h2 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white">Staff Console Sign In</h2>
                    <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                        Enter your authorized staff credentials to access the operations portal.
                    </p>
                </div>

                @if(session('info'))
                    <div class="flex items-start gap-2.5 p-3.5 rounded-xl bg-blue-50 dark:bg-blue-500/10 border border-blue-200 dark:border-blue-500/20 text-blue-700 dark:text-blue-300 text-xs font-medium">
                        <svg class="w-4 h-4 text-blue-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('info') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="flex items-start gap-2.5 p-3.5 rounded-xl bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/20 text-rose-700 dark:text-rose-300 text-xs font-medium">
                        <svg class="w-4 h-4 text-rose-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div class="space-y-1">
                            @foreach($errors->all() as $err)
                                <div>{{ $err }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="space-y-5" @submit="submitting = true">
                    @csrf

                    <div class="space-y-1.5">
                        <label for="email" class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
                            Work Email Address
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                            </div>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="email"
                                placeholder="name@company.com"
                                class="w-full pl-10 pr-3.5 py-2.5 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 rounded-xl text-sm text-slate-900 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-brand-500/25 focus:border-brand-500 transition-all shadow-sm"
                            >
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="password" class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
                            Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <input
                                :type="showPassword ? 'text' : 'password'"
                                id="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Enter your password"
                                class="w-full pl-10 pr-10 py-2.5 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 rounded-xl text-sm text-slate-900 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-brand-500/25 focus:border-brand-500 transition-all shadow-sm"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
                                tabindex="-1"
                            >
                                <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                            <input type="checkbox" name="remember" value="1" class="w-4 h-4 rounded border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-brand-600 focus:ring-brand-500">
                            <span class="text-slate-600 dark:text-slate-400 font-medium">Keep me signed in</span>
                        </label>
                        <span class="text-[11px] font-mono text-slate-400 dark:text-slate-500">Audited Session</span>
                    </div>

                    <button
                        type="submit"
                        :disabled="submitting"
                        class="w-full py-2.5 px-4 rounded-xl font-semibold text-sm bg-brand-600 hover:bg-brand-500 active:bg-brand-700 disabled:opacity-70 text-white shadow-sm shadow-brand-600/20 transition-all flex items-center justify-center gap-2"
                    >
                        <span x-text="submitting ? 'Authenticating...' : 'Sign In to Console'">Sign In to Console</span>
                        <svg x-show="!submitting" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </form>

                <!-- Quick Demo Role Switcher -->
                <div class="pt-5 border-t border-slate-200/80 dark:border-slate-800/80 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Quick Demo Roles</span>
                        <span class="text-[10px] font-mono text-slate-400">Click to auto-fill</span>
                    </div>
                    <div class="grid grid-cols-2 gap-1.5 text-[11px]">
                        <button type="button" onclick="setCredentials('superadmin@isp-mbp.local')" class="px-2.5 py-1.5 rounded-lg bg-slate-50 dark:bg-slate-900 hover:bg-brand-50 dark:hover:bg-brand-500/10 border border-slate-200/80 dark:border-slate-800 hover:border-brand-300 dark:hover:border-brand-500/40 text-left font-medium text-slate-700 dark:text-slate-300 hover:text-brand-700 dark:hover:text-brand-300 transition-colors">
                            Super Admin
                        </button>
                        <button type="button" onclick="setCredentials('orgadmin@isp-mbp.local')" class="px-2.5 py-1.5 rounded-lg bg-slate-50 dark:bg-slate-900 hover:bg-brand-50 dark:hover:bg-brand-500/10 border border-slate-200/80 dark:border-slate-800 hover:border-brand-300 dark:hover:border-brand-500/40 text-left font-medium text-slate-700 dark:text-slate-300 hover:text-brand-700 dark:hover:text-brand-300 transition-colors">
                            Org Admin
                        </button>
                        <button type="button" onclick="setCredentials('opsmanager@isp-mbp.local')" class="px-2.5 py-1.5 rounded-lg bg-slate-50 dark:bg-slate-900 hover:bg-brand-50 dark:hover:bg-brand-500/10 border border-slate-200/80 dark:border-slate-800 hover:border-brand-300 dark:hover:border-brand-500/40 text-left font-medium text-slate-700 dark:text-slate-300 hover:text-brand-700 dark:hover:text-brand-300 transition-colors">
                            Ops Manager
                        </button>
                        <button type="button" onclick="setCredentials('billing@isp-mbp.local')" class="px-2.5 py-1.5 rounded-lg bg-slate-50 dark:bg-slate-900 hover:bg-brand-50 dark:hover:bg-brand-500/10 border border-slate-200/80 dark:border-slate-800 hover:border-brand-300 dark:hover:border-brand-500/40 text-left font-medium text-slate-700 dark:text-slate-300 hover:text-brand-700 dark:hover:text-brand-300 transition-colors">
                            Billing Manager
                        </button>
                        <button type="button" onclick="setCredentials('netadmin@isp-mbp.local')" class="px-2.5 py-1.5 rounded-lg bg-slate-50 dark:bg-slate-900 hover:bg-brand-50 dark:hover:bg-brand-500/10 border border-slate-200/80 dark:border-slate-800 hover:border-brand-300 dark:hover:border-brand-500/40 text-left font-medium text-slate-700 dark:text-slate-300 hover:text-brand-700 dark:hover:text-brand-300 transition-colors">
                            Net Admin
                        </button>
                        <button type="button" onclick="setCredentials('support@isp-mbp.local')" class="px-2.5 py-1.5 rounded-lg bg-slate-50 dark:bg-slate-900 hover:bg-brand-50 dark:hover:bg-brand-500/10 border border-slate-200/80 dark:border-slate-800 hover:border-brand-300 dark:hover:border-brand-500/40 text-left font-medium text-slate-700 dark:text-slate-300 hover:text-brand-700 dark:hover:text-brand-300 transition-colors">
                            Support Desk
                        </button>
                        <button type="button" onclick="setCredentials('accountant@isp-mbp.local')" class="px-2.5 py-1.5 rounded-lg bg-slate-50 dark:bg-slate-900 hover:bg-brand-50 dark:hover:bg-brand-500/10 border border-slate-200/80 dark:border-slate-800 hover:border-brand-300 dark:hover:border-brand-500/40 text-left font-medium text-slate-700 dark:text-slate-300 hover:text-brand-700 dark:hover:text-brand-300 transition-colors">
                            Accountant
                        </button>
                        <button type="button" onclick="setCredentials('readonly@isp-mbp.local')" class="px-2.5 py-1.5 rounded-lg bg-slate-50 dark:bg-slate-900 hover:bg-brand-50 dark:hover:bg-brand-500/10 border border-slate-200/80 dark:border-slate-800 hover:border-brand-300 dark:hover:border-brand-500/40 text-left font-medium text-slate-700 dark:text-slate-300 hover:text-brand-700 dark:hover:text-brand-300 transition-colors">
                            Read Only
                        </button>
                    </div>
                </div>

                <!-- Self-Service Portal Links -->
                <div class="pt-4 border-t border-slate-200/80 dark:border-slate-800/80 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500 dark:text-slate-400">
                    <a href="{{ route('home') }}" class="hover:text-brand-600 dark:hover:text-brand-400 font-medium transition-colors">
                        &larr; Public Website
                    </a>
                    <a href="{{ route('portal.login') }}" class="hover:text-brand-600 dark:hover:text-brand-400 font-medium transition-colors">
                        Subscriber Portal
                    </a>
                    <a href="{{ route('reseller.login') }}" class="hover:text-brand-600 dark:hover:text-brand-400 font-medium transition-colors">
                        Agent Portal
                    </a>
                </div>
            </div>

            <!-- Bottom Security Notice -->
            <div class="text-center text-[11px] text-slate-400 dark:text-slate-500">
                Authorized personnel only. All login attempts and IP addresses are recorded.
            </div>
        </div>

    </div>

    <script>
        function setCredentials(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'Password123!';
        }
    </script>
</body>
</html>
