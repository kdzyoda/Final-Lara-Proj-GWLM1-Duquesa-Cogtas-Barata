<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-white leading-tight">
                    {{ __('Operations Dashboard') }}
                </h2>
                <p class="text-sm text-emerald-100 mt-1">
                    Signed in as <span class="font-semibold text-white">{{ $user->name }}</span>
                    &middot;
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $user->isAdmin() ? 'bg-white text-[#152821]' : 'bg-[#152821] text-white border border-white/30' }}">
                        {{ $user->role }}
                    </span>
                    &middot;
                    Branch: <span class="font-semibold text-white">{{ $user->branch?->name ?? 'All Branches' }}</span>
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Store Control Center & Quick-Action Tiles (Vector SVG Icons Only) --}}
            <div class="rounded-2xl bg-gradient-to-r from-[#183123] via-[#2D6A4F] to-[#489371] text-white shadow-lg overflow-hidden">
                <div class="p-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-white/15 text-emerald-50 text-xs font-bold uppercase tracking-wider mb-2">
                            24/7 Perpetual Inventory
                        </span>
                        <h3 class="text-2xl font-extrabold tracking-tight">Store Control Center</h3>
                        <p class="text-sm text-emerald-50 mt-1">Manage daily sales, stock receiving, shift turnover, and branch inventory.</p>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                        <a href="{{ route('transactions.create') }}" class="flex flex-col items-center justify-center p-3 rounded-xl bg-[#152821] hover:bg-[#1E3B2F] border border-white/25 text-white text-center shadow transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span class="text-xs font-bold mt-1.5">New Transaction</span>
                        </a>
                        <a href="{{ route('products.index') }}" class="flex flex-col items-center justify-center p-3 rounded-xl bg-white/15 hover:bg-white/25 text-white text-center transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                            </svg>
                            <span class="text-xs font-semibold mt-1.5">Products</span>
                        </a>
                        <a href="{{ route('branch-stocks.index') }}" class="flex flex-col items-center justify-center p-3 rounded-xl bg-white/15 hover:bg-white/25 text-white text-center transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72" />
                            </svg>
                            <span class="text-xs font-semibold mt-1.5">Branch Stock</span>
                        </a>
                        <a href="{{ route('shifts.index') }}" class="flex flex-col items-center justify-center p-3 rounded-xl bg-white/15 hover:bg-white/25 text-white text-center transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            <span class="text-xs font-semibold mt-1.5">Shifts</span>
                        </a>
                        <a href="{{ route('suppliers.index') }}" class="flex flex-col items-center justify-center p-3 rounded-xl bg-white/15 hover:bg-white/25 text-white text-center transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                            </svg>
                            <span class="text-xs font-semibold mt-1.5">Suppliers</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Summary Cards (#152821 Section Border) --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl p-4 border border-[#152821]/20 border-t-4 border-t-[#152821]">
                    <div class="text-xs font-bold text-gray-500 uppercase">Organizations</div>
                    <div class="mt-1 text-2xl font-extrabold text-[#152821]">{{ $stats['organizations'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl p-4 border border-[#152821]/20 border-t-4 border-t-[#152821]">
                    <div class="text-xs font-bold text-gray-500 uppercase">Products</div>
                    <div class="mt-1 text-2xl font-extrabold text-[#152821]">{{ $stats['products'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl p-4 border border-[#152821]/20 border-t-4 border-t-[#152821]">
                    <div class="text-xs font-bold text-gray-500 uppercase">Branch Stocks</div>
                    <div class="mt-1 text-2xl font-extrabold text-[#152821]">{{ $stats['branch_stocks'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl p-4 border border-[#152821]/20 border-t-4 border-t-[#152821]">
                    <div class="text-xs font-bold text-gray-500 uppercase">Shifts</div>
                    <div class="mt-1 text-2xl font-extrabold text-[#152821]">{{ $stats['shifts'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl p-4 border border-[#152821]/20 border-t-4 border-t-[#152821]">
                    <div class="text-xs font-bold text-gray-500 uppercase">Transactions</div>
                    <div class="mt-1 text-2xl font-extrabold text-[#152821]">{{ $stats['transactions'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl p-4 border border-[#152821]/20 border-t-4 border-t-[#152821]">
                    <div class="text-xs font-bold text-gray-500 uppercase">Audit Logs</div>
                    <div class="mt-1 text-2xl font-extrabold text-[#152821]">{{ $stats['audit_logs'] }}</div>
                </div>
            </div>

            {{-- Chart.js Analytics --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl p-6 border border-emerald-100">
                    <h3 class="text-base font-bold text-gray-900 mb-4">Branch Stock Levels vs Reorder Point</h3>
                    <div class="relative h-72">
                        <canvas id="stockLevelsChart"></canvas>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl p-6 border border-emerald-100">
                    <h3 class="text-base font-bold text-gray-900 mb-4">Transactions by Type</h3>
                    <div class="relative h-72">
                        <canvas id="transactionTypesChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- Recent Shifts --}}
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl p-6 border border-emerald-100">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-gray-900">Recent Shifts</h3>
                    <a href="{{ route('shifts.index') }}" class="text-xs font-bold text-[#2D6A4F] hover:underline">View All Shifts &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead>
                            <tr>
                                <th class="px-4 py-2.5 text-left text-xs font-bold uppercase">Shift #</th>
                                <th class="px-4 py-2.5 text-left text-xs font-bold uppercase">Branch</th>
                                <th class="px-4 py-2.5 text-left text-xs font-bold uppercase">Operator</th>
                                <th class="px-4 py-2.5 text-left text-xs font-bold uppercase">Reviewed By</th>
                                <th class="px-4 py-2.5 text-left text-xs font-bold uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($recentShifts as $shift)
                                <tr>
                                    <td class="px-4 py-2.5 font-semibold text-gray-900">{{ $shift->shift_number }}</td>
                                    <td class="px-4 py-2.5 text-gray-700">{{ $shift->branch?->name }}</td>
                                    <td class="px-4 py-2.5 text-gray-700">{{ $shift->user?->name }}</td>
                                    <td class="px-4 py-2.5 text-gray-700">{{ $shift->reviewer?->name ?? 'Pending Review' }}</td>
                                    <td class="px-4 py-2.5">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold {{ $shift->status === 'open' ? 'bg-emerald-100 text-[#1E4631]' : 'bg-gray-100 text-gray-700' }}">
                                            {{ ucfirst($shift->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-3 text-gray-500">No shifts recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Recent Transactions --}}
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl p-6 border border-emerald-100">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-gray-900">Recent Transactions</h3>
                    <a href="{{ route('transactions.index') }}" class="text-xs font-bold text-[#2D6A4F] hover:underline">View All Transactions &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead>
                            <tr>
                                <th class="px-4 py-2.5 text-left text-xs font-bold uppercase">Transaction #</th>
                                <th class="px-4 py-2.5 text-left text-xs font-bold uppercase">Type</th>
                                <th class="px-4 py-2.5 text-left text-xs font-bold uppercase">Shift</th>
                                <th class="px-4 py-2.5 text-left text-xs font-bold uppercase">Supplier</th>
                                <th class="px-4 py-2.5 text-left text-xs font-bold uppercase">Posted By</th>
                                <th class="px-4 py-2.5 text-left text-xs font-bold uppercase">Items</th>
                                <th class="px-4 py-2.5 text-left text-xs font-bold uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($recentTransactions as $txn)
                                <tr>
                                    <td class="px-4 py-2.5 font-semibold text-gray-900">{{ $txn->transaction_number }}</td>
                                    <td class="px-4 py-2.5">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold {{ $txn->transaction_type === 'sale' ? 'bg-emerald-100 text-[#152821]' : ($txn->transaction_type === 'stock_in' ? 'bg-emerald-200/70 text-[#152821]' : 'bg-gray-100 text-[#152821]') }}">
                                            {{ ucwords(str_replace('_', ' ', $txn->transaction_type)) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2.5 text-gray-700">{{ $txn->shift?->shift_number }}</td>
                                    <td class="px-4 py-2.5 text-gray-700">{{ $txn->supplier?->name ?? '—' }}</td>
                                    <td class="px-4 py-2.5 text-gray-700">{{ $txn->postedBy?->name ?? '—' }}</td>
                                    <td class="px-4 py-2.5 text-gray-700">{{ $txn->items->count() }}</td>
                                    <td class="px-4 py-2.5 text-gray-700">{{ ucfirst($txn->status) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-3 text-gray-500">No transactions recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const stockData = @json($stockChart);
            const txnData = @json($transactionChart);

            const stockCtx = document.getElementById('stockLevelsChart');
            if (stockCtx && typeof Chart !== 'undefined') {
                new Chart(stockCtx, {
                    type: 'bar',
                    data: {
                        labels: stockData.labels,
                        datasets: [
                            {
                                label: 'Quantity on Hand',
                                data: stockData.quantities,
                                backgroundColor: '#2D6A4F',
                                borderRadius: 6
                            },
                            {
                                label: 'Reorder Level',
                                data: stockData.reorderLevels,
                                backgroundColor: '#74BE9C',
                                borderRadius: 6
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { position: 'bottom' } },
                        scales: { y: { beginAtZero: true } }
                    }
                });
            }

            const txnCtx = document.getElementById('transactionTypesChart');
            if (txnCtx && typeof Chart !== 'undefined') {
                new Chart(txnCtx, {
                    type: 'doughnut',
                    data: {
                        labels: txnData.labels,
                        datasets: [{
                            data: txnData.counts,
                            backgroundColor: ['#152821', '#2D6A4F', '#5CA986', '#95D5B2'],
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { position: 'bottom' } }
                    }
                });
            }
        });
    </script>
    @endpush
</x-app-layout>
