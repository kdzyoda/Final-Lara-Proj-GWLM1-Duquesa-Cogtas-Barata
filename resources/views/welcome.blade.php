<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>7-Eleven Ampayon — Multi-Branch Inventory &amp; Sales Management System</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#f3f8f5] text-gray-900">
        {{-- 7-Eleven 3-Stripe Signature Bar --}}
        <div class="h-2 w-full flex">
            <div class="flex-1 bg-[#F37021]"></div>
            <div class="flex-1 bg-[#00703C]"></div>
            <div class="flex-1 bg-[#EE2526]"></div>
        </div>

        <header class="bg-white border-b border-emerald-100 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <x-application-logo class="w-10 h-10 rounded-xl shadow-sm" />
                    <div>
                        <div class="font-extrabold text-base text-emerald-950 leading-tight">7-Eleven Ampayon, Butuan City</div>
                        <div class="text-xs text-emerald-700 font-medium">Multi-Branch Inventory &amp; Sales Management System</div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-[#00703C] text-white text-sm font-semibold hover:bg-emerald-800 transition">
                            Open Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 rounded-xl border border-emerald-700 text-emerald-800 text-sm font-semibold hover:bg-emerald-50 transition">
                            Log In
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-[#F37021] text-white text-sm font-semibold hover:bg-orange-600 transition shadow-sm">
                                Register Staff
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">
            {{-- Hero Banner --}}
            <section class="rounded-3xl bg-gradient-to-r from-[#00703C] via-emerald-800 to-emerald-900 text-white p-8 sm:p-10 shadow-xl relative overflow-hidden">
                <div class="max-w-3xl relative z-10">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-[#F37021] text-white mb-4">
                        IT 110 &middot; GWLM1 &middot; 24/7 Perpetual Inventory
                    </span>
                    <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                        24-Hour Convenience Store Inventory, Shift Turnover &amp; Sales Operations
                    </h1>
                    <p class="mt-3 text-emerald-100 text-sm sm:text-base leading-relaxed">
                        Centralized product catalog, real-time branch stock tracking, atomic sales/receiving transactions, and shift-based liquidation inspired by 7-Eleven Ampayon, Butuan City.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-xl bg-[#F37021] hover:bg-orange-600 text-white font-bold text-sm shadow transition">
                                Go to Operations Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl bg-[#F37021] hover:bg-orange-600 text-white font-bold text-sm shadow transition">
                                Staff &amp; Admin Sign In
                            </a>
                            <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-semibold text-sm backdrop-blur transition">
                                Create Staff Account
                            </a>
                        @endauth
                    </div>
                </div>
            </section>

            {{-- Module Ownership Cards --}}
            <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl p-6 border border-emerald-100 shadow-sm">
                    <div class="w-11 h-11 rounded-xl bg-emerald-100 text-[#00703C] flex items-center justify-center font-extrabold text-lg mb-4">1</div>
                    <h2 class="text-lg font-bold text-gray-900">Authentication, Dashboard &amp; RBAC</h2>
                    <p class="text-xs font-semibold text-[#00703C] uppercase mt-1">Member 1: Khizha Duquesa</p>
                    <p class="text-sm text-gray-600 mt-2">Laravel Breeze auth, Admin &amp; Staff roles, branch isolation, security headers, and Chart.js operational analytics.</p>
                </div>

                <div class="bg-white rounded-2xl p-6 border border-orange-100 shadow-sm">
                    <div class="w-11 h-11 rounded-xl bg-orange-100 text-[#F37021] flex items-center justify-center font-extrabold text-lg mb-4">2</div>
                    <h2 class="text-lg font-bold text-gray-900">Main Records &amp; Branch Stock</h2>
                    <p class="text-xs font-semibold text-[#F37021] uppercase mt-1">Member 2: Demart Cogtas</p>
                    <p class="text-sm text-gray-600 mt-2">Products, categories, measurement units, suppliers, and branch stock monitoring with search, filters, and reorder alerts.</p>
                </div>

                <div class="bg-white rounded-2xl p-6 border border-red-100 shadow-sm">
                    <div class="w-11 h-11 rounded-xl bg-red-100 text-[#EE2526] flex items-center justify-center font-extrabold text-lg mb-4">3</div>
                    <h2 class="text-lg font-bold text-gray-900">Transactions, Shifts &amp; Notes</h2>
                    <p class="text-xs font-semibold text-[#EE2526] uppercase mt-1">Member 3: Eleanore Barata</p>
                    <p class="text-sm text-gray-600 mt-2">Multi-item sales, stock-in, and adjustments with live total computation, perpetual stock updates, and shift reconciliation.</p>
                </div>
            </section>
        </main>

        <footer class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-center text-xs text-gray-500 border-t border-emerald-100">
            Academic Prototype &middot; IT 110 GWLM1 &middot; Inspired by 7-Eleven Ampayon, Butuan City (Not officially affiliated).
        </footer>
    </body>
</html>
