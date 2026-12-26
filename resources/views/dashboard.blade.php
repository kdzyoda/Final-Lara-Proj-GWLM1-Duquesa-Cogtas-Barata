<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Multi-Branch Inventory & Sales Dashboard') }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Welcome, <span class="font-medium text-gray-700">{{ $user->name }}</span>
                    &middot;
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 uppercase">
                        {{ $user->role }}
                    </span>
                    &middot;
                    Branch: <span class="font-medium text-gray-700">{{ $user->branch?->name ?? 'Unassigned' }}</span>
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Summary Cards --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 border border-gray-100">
                    <div class="text-xs font-semibold text-gray-500 uppercase">Organizations</div>
                    <div class="mt-1 text-2xl font-bold text-gray-900">{{ $stats['organizations'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 border border-gray-100">
                    <div class="text-xs font-semibold text-gray-500 uppercase">Products</div>
                    <div class="mt-1 text-2xl font-bold text-gray-900">{{ $stats['products'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 border border-gray-100">
                    <div class="text-xs font-semibold text-gray-500 uppercase">Branch Stocks</div>
                    <div class="mt-1 text-2xl font-bold text-gray-900">{{ $stats['branch_stocks'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 border border-gray-100">
                    <div class="text-xs font-semibold text-gray-500 uppercase">Shifts</div>
                    <div class="mt-1 text-2xl font-bold text-gray-900">{{ $stats['shifts'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 border border-gray-100">
                    <div class="text-xs font-semibold text-gray-500 uppercase">Transactions</div>
                    <div class="mt-1 text-2xl font-bold text-gray-900">{{ $stats['transactions'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 border border-gray-100">
                    <div class="text-xs font-semibold text-gray-500 uppercase">Audit Logs</div>
                    <div class="mt-1 text-2xl font-bold text-gray-900">{{ $stats['audit_logs'] }}</div>
                </div>
            </div>

            {{-- Chart.js Analytics --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
                    <h3 class="text-base font-semibold text-gray-800 mb-4">Branch Stock Levels vs Reorder Point</h3>
                    <div class="relative h-72">
                        <canvas id="stockLevelsChart"></canvas>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
                    <h3 class="text-base font-semibold text-gray-800 mb-4">Transactions by Type</h3>
                    <div class="relative h-72">
                        <canvas id="transactionTypesChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- Recent Shifts --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
                <h3 class="text-base font-semibold text-gray-800 mb-4">Recent Shifts</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Shift #</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Branch</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Operator</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Reviewed By</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($recentShifts as $shift)
                                <tr>
                                    <td class="px-4 py-2 font-medium text-gray-900">{{ $shift->shift_number }}</td>
                                    <td class="px-4 py-2 text-gray-700">{{ $shift->branch?->name }}</td>
                                    <td class="px-4 py-2 text-gray-700">{{ $shift->user?->name }}</td>
                                    <td class="px-4 py-2 text-gray-700">{{ $shift->reviewer?->name ?? 'Pending Review' }}</td>
                                    <td class="px-4 py-2 text-gray-700">{{ ucfirst($shift->status) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-3 text-gray-500">No shifts recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Recent Transactions --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
                <h3 class="text-base font-semibold text-gray-800 mb-4">Recent Transactions</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Transaction #</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Type</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Shift</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Supplier</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Posted By</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Items</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($recentTransactions as $txn)
                                <tr>
                                    <td class="px-4 py-2 font-medium text-gray-900">{{ $txn->transaction_number }}</td>
                                    <td class="px-4 py-2 text-gray-700">{{ ucwords(str_replace('_', ' ', $txn->transaction_type)) }}</td>
                                    <td class="px-4 py-2 text-gray-700">{{ $txn->shift?->shift_number }}</td>
                                    <td class="px-4 py-2 text-gray-700">{{ $txn->supplier?->name ?? '—' }}</td>
                                    <td class="px-4 py-2 text-gray-700">{{ $txn->postedBy?->name ?? '—' }}</td>
                                    <td class="px-4 py-2 text-gray-700">{{ $txn->items->count() }}</td>
                                    <td class="px-4 py-2 text-gray-700">{{ ucfirst($txn->status) }}</td>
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
                                backgroundColor: '#78350f',
                                borderRadius: 6
                            },
                            {
                                label: 'Reorder Level',
                                data: stockData.reorderLevels,
                                backgroundColor: '#d97706',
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
                            backgroundColor: ['#78350f', '#d97706', '#b45309', '#f59e0b'],
                            borderWidth: 1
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
