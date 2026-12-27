<x-app-layout>
    <x-slot name="header">
        <div class="dashboard-banner">
            <div>
                <h2>{{ __('Multi-Branch Inventory & Sales Dashboard') }}</h2>
                <p>
                    Welcome, {{ $user->name }} &middot;
                    <span>{{ $user->role }}</span>
                    &middot; Branch: {{ $user->branch?->name ?? 'Unassigned' }}
                </p>
            </div>
            <svg class="storefront" viewBox="0 0 140 130" aria-hidden="true">
                <defs>
                    <linearGradient id="wall" x2="0" y2="1">
                        <stop stop-color="#fff"/><stop offset="1" stop-color="#71bedb"/>
                    </linearGradient>
                    <linearGradient id="glass" x2="1" y2="1">
                        <stop stop-color="#0a4367"/><stop offset="1" stop-color="#4cb4d1"/>
                    </linearGradient>
                    <linearGradient id="awning" x2="0" y2="1">
                        <stop stop-color="#ffc1a9"/><stop offset="1" stop-color="#dc7670"/>
                    </linearGradient>
                </defs>
                <path stroke="#153e5b" stroke-width="6" d="M46 28v22m48-22v22"/>
                <rect x="30" y="5" width="80" height="31" rx="5" fill="#f3fbff"/>
                <text x="70" y="29" text-anchor="middle" fill="#12456d" font-size="25" font-weight="800">24/7</text>
                <path d="M17 61h106l6 59H11Z" fill="url(#wall)"/>
                <path fill="#174d70" d="M8 119h124v8H8zM24 76h38v44H24zM70 76h46v32H70z"/>
                <path fill="url(#glass)" d="M28 78h13v39H28zM45 78h13v39H45zM74 78h38v26H74z"/>
                <path fill="#d4f8ff" opacity=".7" d="m76 103 18-24h8l-18 24zm13 0 18-24h4l-18 24zM29 94l11-14v8l-11 14z"/>
                <path fill="#c0eaf4" d="M68 106h50v4H68z"/>
                <path d="M15 55h110l8 20q-9 13-18 0-9 13-18 0-9 13-18 0-9 13-18 0-9 13-18 0-9 13-18 0-9 13-18 0Z" fill="#f2fbff"/>
                <path fill="#3594ba" d="M15 55h16l-6 20q-9 13-18 0zm32 0h15l-1 20q-9 13-18 0zm31 0h15l4 20q-9 13-18 0zm31 0h16l8 20q-9 13-18 0z"/>
                <rect x="9" y="41" width="122" height="17" rx="4" fill="url(#awning)"/>
            </svg>
        </div>
    </x-slot>

    <div class="dashboard">
        <dl class="dashboard-metrics">
            @foreach ($stats as $key => $value)
                <div class="metric metric-{{ $key }}">
                    <dt>
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor">
                            @switch($key)
                                @case('organizations')
                                    <circle cx="12" cy="7" r="4"/><circle cx="4" cy="9" r="2.7"/><circle cx="20" cy="9" r="2.7"/>
                                    <path d="M5 21v-2a7 7 0 0 1 14 0v2zM0 18v-1a4 4 0 0 1 7-3q-2 1-3 4zm24 0h-4q-1-3-3-4a4 4 0 0 1 7 3z"/>
                                    @break
                                @case('products')
                                    <path fill-rule="evenodd" d="m12 1 10 5-10 5L2 6zm0 3L8 6l4 2 4-2zM2 8l9 4.5v10L2 18zm20 0-9 4.5v10l9-4.5z"/>
                                    @break
                                @case('branch_stocks')
                                    <path fill-rule="evenodd" d="m1 8 11-7 11 7v14h-7v-2h3V10H5v10h3v2H1zM9 6v1.5h6V6zm0 8h6v8H9z"/>
                                    @break
                                @case('shifts')
                                    <path d="M2 6h14l-3-3 2-2 7 6.5-7 6-2-2L16 9H2zm20 12H8l3 3-2 2-7-6.5 7-6 2 2L8 15h14z"/>
                                    @break
                                @case('transactions')
                                    <path fill-rule="evenodd" d="M2 5a3 3 0 0 1 3-3h13v4H5a1 1 0 0 0 0 2h16v3h-6a4 4 0 0 0 0 8h6v3H5a3 3 0 0 1-3-3zm13 8h8v4h-8a2 2 0 0 1 0-4zm1 1a1 1 0 1 0 0 2 1 1 0 1 0 0-2"/>
                                    @break
                                @case('audit_logs')
                                    <path fill-rule="evenodd" d="M7 4V2h9v4H7zM3 4h2v4h13V4h2v7a7 7 0 0 0-8 11H3zm3 6v2h9v-2zm0 4v2h5v-2z"/>
                                    <path d="m14 18 3 3 6-7" fill="none" stroke="currentColor" stroke-width="2.5"/>
                            @endswitch
                        </svg>
                        {{ ucwords(str_replace('_', ' ', $key)) }}
                    </dt>
                    <dd>{{ number_format($value) }}</dd>
                </div>
            @endforeach
        </dl>

        <form method="GET" action="{{ route('dashboard') }}" class="dashboard-charts">
            @if ($showAllShifts)
                <input type="hidden" name="all_shifts" value="1">
            @endif
            <section class="dashboard-panel">
                <div class="panel-heading">
                    <h3>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 20v-6m7 6V8m7 12V3" stroke-width="4"/></svg>
                        Branch Stock Levels vs Reorder Point
                    </h3>
                    @if ($branches->count() > 1)
                        <select name="branch_id" aria-label="Stock chart branch" onchange="this.form.requestSubmit()">
                            <option value="">All Branches</option>
                            @foreach ($branches as $option)
                                <option value="{{ $option->id }}" @selected($branch?->is($option))>{{ $option->name }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>
                <div class="stock-scroll">
                    <div class="stock-plot">
                        <canvas id="stockLevelsChart" role="img" aria-label="Stock quantities and reorder levels by product"></canvas>
                        @if ($branchStocks->isEmpty())
                            <p class="chart-empty">No stock records available.</p>
                        @endif
                    </div>
                </div>
                <div class="stock-legend">
                    @if ($branchStocks->previousPageUrl())
                        <a href="{{ $branchStocks->previousPageUrl() }}" aria-label="Previous products" title="Previous products">&larr;</a>
                    @endif
                    <span>Quantity on Hand</span><span>Reorder Level</span>
                    @if ($branchStocks->nextPageUrl())
                        <a href="{{ $branchStocks->nextPageUrl() }}" aria-label="Next products" title="Next products">&rarr;</a>
                    @endif
                </div>
            </section>
            <section class="dashboard-panel">
                <div class="panel-heading">
                    <h3>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 3a9 9 0 1 0 11 11H10zM14 2v8h8a9 9 0 0 0-8-8Z"/></svg>
                        Transactions by Type
                    </h3>
                    <select name="period" aria-label="Transaction period" onchange="this.form.requestSubmit()">
                        @foreach ($periods as $key => $label)
                            <option value="{{ $key }}" @selected($period === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="transaction-plot">
                    <div class="transaction-ring">
                        <canvas id="transactionTypesChart" aria-hidden="true"></canvas>
                        <div><strong>{{ number_format($transactionChart['total']) }}</strong>Total</div>
                    </div>
                    <dl class="transaction-legend">
                        @forelse ($transactionChart['labels'] as $index => $label)
                            @php($count = $transactionChart['counts'][$index])
                            <div style="--swatch: {{ $transactionChart['colors'][$index] }}">
                                <dt>{{ $label }}</dt>
                                <dd title="{{ $count }} transactions">{{ round($count * 100 / $transactionChart['total'], 1) }}%</dd>
                            </div>
                        @empty
                            <div>No transactions in this period.</div>
                        @endforelse
                    </dl>
                </div>
            </section>
        </form>

        {{-- Recent Shifts --}}
        <section class="dashboard-panel" id="shifts">
            <div class="panel-heading">
                <h3>
                    <svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 6v6l4 2"/></svg>
                    {{ $showAllShifts ? 'All Shifts' : 'Recent Shifts' }}
                </h3>
                <a class="shift-toggle" href="{{ request()->fullUrlWithQuery(['all_shifts' => $showAllShifts ? null : 1, 'shift_page' => null]) }}#shifts">
                    {{ $showAllShifts ? 'Show Recent' : 'View All' }} <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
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
                                <td class="px-4 py-2 text-gray-700"><span class="shift-status" data-status="{{ $shift->status }}">{{ ucfirst($shift->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-3 text-gray-500">No shifts recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($showAllShifts)
                {{ $recentShifts->links() }}
            @endif
        </section>

        <section class="dashboard-panel">
            <div class="panel-heading">
                <h3>
                    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 7h18l-4-4M21 17H3l4 4"/></svg>
                    Recent Transactions
                </h3>
            </div>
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
                                <td class="px-4 py-2 text-gray-700">{{ $txn->items_count }}</td>
                                <td class="px-4 py-2 text-gray-700">{{ ucfirst($txn->status) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-3 text-gray-500">No transactions recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    @push('scripts')
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=figtree:700,800&display=swap">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Chart === 'undefined') return;

            const stock = {{ Js::from($stockChart) }};
            const transactions = {{ Js::from($transactionChart) }};
            const options = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                animation: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? false : { duration: 350 },
            };

            // Break long names at word boundaries, keeping full names and units in the tooltip.
            function productLabel(name) {
                const lines = [''];
                for (const word of name.split(/\s+/)) {
                    const last = lines.length - 1;
                    if (lines[last] && lines[last].length + word.length > 11) lines.push(word);
                    else lines[last] = (lines[last] + ' ' + word).trim();
                }
                return lines.slice(0, 2).map((line, i) =>
                    line.length > 12 || (i === 1 && lines.length > 2) ? line.slice(0, 11) + '…' : line
                );
            }

            if (stock.names.length) {
                const ticks = {
                    color: '#092648',
                    font: context => ({
                        family: 'Figtree, Segoe UI, sans-serif',
                        size: Math.min(16, Math.max(10, context.chart.width / 42)),
                        weight: 'bold',
                    }),
                };
                new Chart(document.getElementById('stockLevelsChart'), {
                    type: 'bar',
                    data: {
                        labels: stock.names.map(productLabel),
                        datasets: [
                            { label: 'Quantity on Hand', data: stock.quantities, backgroundColor: '#863300' },
                            { label: 'Reorder Level', data: stock.reorderLevels, backgroundColor: '#ff8000' },
                        ],
                    },
                    options: {
                        ...options,
                        datasets: { bar: { borderRadius: 6, barPercentage: .97, categoryPercentage: .66 } },
                        plugins: {
                            ...options.plugins,
                            tooltip: { callbacks: { title: items => stock.labels[items[0].dataIndex] } },
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: { display: true, text: 'Quantity', ...ticks },
                                ticks: { ...ticks, maxTicksLimit: 5, padding: 8 },
                                grid: { color: '#dce5f1', lineWidth: 1.5 },
                            },
                            x: {
                                ticks: { ...ticks, maxRotation: 0, autoSkip: false, padding: 6 },
                                grid: { display: false },
                            },
                        },
                    },
                });
            }

            new Chart(document.getElementById('transactionTypesChart'), {
                type: 'doughnut',
                data: {
                    labels: transactions.total ? transactions.labels : ['No transactions'],
                    datasets: [{
                        data: transactions.total ? transactions.counts : [1],
                        backgroundColor: transactions.total ? transactions.colors : ['#edf1f7'],
                        borderWidth: 2,
                    }],
                },
                options: {
                    ...options,
                    cutout: '56%',
                    plugins: { ...options.plugins, tooltip: { enabled: transactions.total > 0 } },
                },
            });
        });
    </script>
    @endpush
</x-app-layout>
