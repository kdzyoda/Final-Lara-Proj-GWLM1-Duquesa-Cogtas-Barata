<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Multi-Branch Inventory &amp; Sales Management System</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#f3f8f5] text-gray-900">
        <header class="bg-white border-b border-emerald-100 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <x-application-logo class="w-10 h-10 rounded-xl shadow-sm" />
                    <div>
                        <div class="font-extrabold text-base text-[#183123] leading-tight">Multi-Branch Inventory &amp; Sales</div>
                        <div class="text-xs text-[#2D6A4F] font-medium">7-Eleven Ampayon, Butuan City Operations</div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-[#2D6A4F] text-white text-sm font-semibold hover:bg-[#1E4631] transition">
                            Open Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 rounded-xl border border-[#2D6A4F] text-[#1E4631] text-sm font-semibold hover:bg-emerald-50 transition">
                            Log In
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-[#2D6A4F] text-white text-sm font-semibold hover:bg-[#1E4631] transition shadow-sm">
                                Register Staff
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">
            <section class="rounded-3xl bg-gradient-to-r from-[#183123] via-[#2D6A4F] to-[#489371] text-white p-8 sm:p-10 shadow-xl">
                <div class="max-w-3xl">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-white/15 text-emerald-50 mb-4">
                        24/7 Perpetual Inventory Methodology
                    </span>
                    <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                        Centralized Multi-Branch Inventory, Shift Turnover &amp; Sales Operations
                    </h1>
                    <p class="mt-3 text-emerald-50 text-sm sm:text-base leading-relaxed">
                        Real-time branch stock monitoring, atomic sales and stock-receiving transactions, and shift-based reconciliation for 24-hour retail operations.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-xl bg-white text-[#183123] hover:bg-emerald-50 font-bold text-sm shadow transition">
                                Go to Operations Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl bg-white text-[#183123] hover:bg-emerald-50 font-bold text-sm shadow transition">
                                Staff &amp; Admin Sign In
                            </a>
                            <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-semibold text-sm transition">
                                Create Staff Account
                            </a>
                        @endauth
                    </div>
                </div>
            </section>

            <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl p-6 border border-emerald-100 shadow-sm">
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-[#1E4631] flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900">Authentication, Dashboard &amp; RBAC</h2>
                    <p class="text-sm text-gray-600 mt-2">Role-based access control, branch-scoped isolation, audit trail logging, and real-time operational analytics.</p>
                </div>

                <div class="bg-white rounded-2xl p-6 border border-emerald-100 shadow-sm">
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-[#2D6A4F] flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900">Catalog &amp; Branch Stock</h2>
                    <p class="text-sm text-gray-600 mt-2">Centralized product catalog, categories, measurement units, suppliers, and per-branch reorder threshold tracking.</p>
                </div>

                <div class="bg-white rounded-2xl p-6 border border-emerald-100 shadow-sm">
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-[#489371] flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900">Transactions &amp; Shift Turnover</h2>
                    <p class="text-sm text-gray-600 mt-2">Multi-item sales, stock receiving, and adjustments with automatic perpetual inventory updates and shift reconciliation.</p>
                </div>
            </section>
        </main>
    </body>
</html>
