<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-emerald-950 leading-tight">
                    {{ __('7-Eleven Ampayon — Operations Dashboard') }}
                </h2>
                <p class="text-sm text-gray-600 mt-1">
                    Welcome, <span class="font-semibold text-gray-900">{{ $user->name }}</span>
                    &middot;
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $user->isAdmin() ? 'bg-[#00703C] text-white' : 'bg-[#F37021] text-white' }}">
                        {{ $user->role }}
                    </span>
                    &middot;
                    Branch: <span class="font-semibold text-emerald-900">{{ $user->branch?->name ?? 'All Branches' }}</span>
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- 7-Eleven Retail Hero & Quick-Action Tiles --}}
            <div class="rounded-2xl bg-gradient-to-r from-[#00703C] via-emerald-800 to-emerald-900 text-white shadow-lg overflow-hidden">
                <div class="h-1.5 w-full flex">
                    <div class="flex-1 bg-[#F37021]"></div>
                    <div class="flex-1 bg-emerald-400"></div>
                    <div class="flex-1 bg-[#EE2526]"></div>
                </div>
                <div class="p-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-white/15 text-emerald-100 text-xs font-bold uppercase tracking-wider mb-2">
                            24/7 Perpetual Inventory
                        </span>
                        <h3 class="text-2xl font-extrabold tracking-tight">Store Control Center</h3>
                        <p class="text-sm text-emerald-100 mt-1">Jump straight into daily sales, stock receiving, shift turnover, or catalog management.</p>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                        <a href="{{ route('transactions.create') }}" class="flex flex-col items-center justify-center p-3 rounded-xl bg-[#F37021] hover:bg-orange-600 text-white text-center shadow transition">
                            <span class="text-lg font-extrabold">+</span>
                            <span class="text-xs font-bold mt-0.5">New Sale/Stock</span>
                        </a>
                        <a href="{{ route('products.index') }}" class="flex flex-col items-center justify-center p-3 rounded-xl bg-white/15 hover:bg-white/25 text-white text-center transition">
                            <span class="text-lg font-extrabold">&#128230;</span>
                            <span class="text-xs font-semibold mt-0.5">Products</span>
                        </a>
                        <a href="{{ route('branch-stocks.index') }}" class="flex flex-col items-center justify-center p-3 rounded-xl bg-white/15 hover:bg-white/25 text-white text-center transition">
                            <span class="text-lg font-extrabold">&#127978;</span>
                            <span class="text-xs font-semibold mt-0.5">Branch Stock</span>
                        </a>
                        <a href="{{ route('shifts.index') }}" class="flex flex-col items-center justify-center p-3 rounded-xl bg-white/15 hover:bg-white/25 text-white text-center transition">
                            <span class="text-lg font-extrabold">&#9200;</span>
                            <span class="text-xs font-semibold mt-0.5">Shifts</span>
                        </a>
                        <a href="{{ route('suppliers.index') }}" class="flex flex-col items-center justify-center p-3 rounded-xl bg-white/15 hover:bg-white/25 text-white text-center transition">
                            <span class="text-lg font-extrabold">&#128666;</span>
                            <span class="text-xs font-semibold mt-0.5">Suppliers</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Summary Cards --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl p-4 border-t-4 border-[#00703C]">
                    <div class="text-xs font-bold text-gray-500 uppercase">Organizations</div>
                    <div class="mt-1 text-2xl font-extrabold text-gray-900">{{ $stats['organizations'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl p-4 border-t-4 border-[#F37021]">
                    <div class="text-xs font-bold text-gray-500 uppercase">Products</div>
                    <div class="mt-1 text-2xl font-extrabold text-gray-900">{{ $stats['products'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl p-4 border-t-4 border-[#EE2526]">
                    <div class="text-xs font-bold text-gray-500 uppercase">Branch Stocks</div>
                    <div class="mt-1 text-2xl font-extrabold text-gray-900">{{ $stats['branch_stocks'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl p-4 border-t-4 border-emerald-500">
                    <div class="text-xs font-bold text-gray-500 uppercase">Shifts</div>
                    <div class="mt-1 text-2xl font-extrabold text-gray-900">{{ $stats['shifts'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl p-4 border-t-4 border-amber-500">
                    <div class="text-xs font-bold text-gray-500 uppercase">Transactions</div>
                    <div class="mt-1 text-2xl font-extrabold text-gray-900">{{ $stats['transactions'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl p-4 border-t-4 border-slate-600">
                    <div class="text-xs font-bold text-gray-500 uppercase">Audit Logs</div>
                    <div class="mt-1 text-2xl font-extrabold text-gray-900">{{ $stats['audit_logs'] }}</div>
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
                    <a href="{{ route('shifts.index') }}" class="text-xs font-bold text-[#00703C] hover:underline">View All Shifts &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-emerald-50/70">
                            <tr>
                                <th class="px-4 py-2.5 text-left text-xs font-bold text-emerald-900 uppercase">Shift #</th>
                                <th class="px-4 py-2.5 text-left text-xs font-bold text-emerald-900 uppercase">Branch</th>
                                <th class="px-4 py-2.5 text-left text-xs font-bold text-emerald-900 uppercase">Operator</th>
                                <th class="px-4 py-2.5 text-left text-xs font-bold text-emerald-900 uppercase">Reviewed By</th>
                                <th class="px-4 py-2.5 text-left text-xs font-bold text-emerald-900 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($recentShifts as $shift)
                                <tr class="hover:bg-emerald-50/30">
                                    <td class="px-4 py-2.5 font-semibold text-gray-900">{{ $shift->shift_number }}</td>
                                    <td class="px-4 py-2.5 text-gray-700">{{ $shift->branch?->name }}</td>
                                    <td class="px-4 py-2.5 text-gray-700">{{ $shift->user?->name }}</td>
                                    <td class="px-4 py-2.5 text-gray-700">{{ $shift->reviewer?->name ?? 'Pending Review' }}</td>
                                    <td class="px-4 py-2.5">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold {{ $shift->status === 'open' ? 'bg-emerald-100 text-[#00703C]' : 'bg-gray-100 text-gray-700' }}">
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
                    <a href="{{ route('transactions.index') }}" class="text-xs font-bold text-[#F37021] hover:underline">View All Transactions &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-emerald-50/70">
                            <tr>
                                <th class="px-4 py-2.5 text-left text-xs font-bold text-emerald-900 uppercase">Transaction #</th>
                                <th class="px-4 py-2.5 text-left text-xs font-bold text-emerald-900 uppercase">Type</th>
                                <th class="px-4 py-2.5 text-left text-xs font-bold text-emerald-900 uppercase">Shift</th>
                                <th class="px-4 py-2.5 text-left text-xs font-bold text-emerald-900 uppercase">Supplier</th>
                                <th class="px-4 py-2.5 text-left text-xs font-bold text-emerald-900 uppercase">Posted By</th>
                                <th class="px-4 py-2.5 text-left text-xs font-bold text-emerald-900 uppercase">Items</th>
                                <th class="px-4 py-2.5 text-left text-xs font-bold text-emerald-900 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($recentTransactions as $txn)
                                <tr class="hover:bg-emerald-50/30">
                                    <td class="px-4 py-2.5 font-semibold text-gray-900">{{ $txn->transaction_number }}</td>
                                    <td class="px-4 py-2.5">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold {{ $txn->transaction_type === 'sale' ? 'bg-orange-100 text-[#F37021]' : ($txn->transaction_type === 'stock_in' ? 'bg-emerald-100 text-[#00703C]' : 'bg-red-100 text-[#EE2526]') }}">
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
                                backgroundColor: '#00703C',
                                borderRadius: 6
                            },
                            {
                                label: 'Reorder Level',
                                data: stockData.reorderLevels,
                                backgroundColor: '#F37021',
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
                            backgroundColor: ['#00703C', '#F37021', '#EE2526', '#F59E0B'],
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
