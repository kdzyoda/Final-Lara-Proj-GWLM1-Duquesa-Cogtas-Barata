<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Transactions</h2>
        <p class="text-sm">Sales, stock-ins and adjustments.</p>
    </x-slot>

    <div class="store-page">
        <form method="GET" action="{{ route('transactions.index') }}" class="store-filters mb-4" role="search">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search number"
                   aria-label="Search transaction number" class="flex-1 rounded-md border-gray-300">
            <select name="type" aria-label="Transaction type" class="rounded-md border-gray-300 pr-10">
                <option value="">All types</option>
                @foreach (['sale' => 'Sale', 'stock_in' => 'Stock in', 'adjustment' => 'Adjustment'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
                @endforeach
            </select>

            <x-primary-button>Search</x-primary-button>
            <a href="{{ route('transactions.index') }}" class="px-4 py-2 border rounded-md bg-white">Clear</a>
        </form>
        <a href="{{ route('transactions.create') }}" class="inline-block mb-4 px-4 py-2 bg-gray-800 text-white rounded-md">
            + New transaction
        </a>
        <div class="bg-white shadow rounded-lg overflow-x-auto">
            <table class="store-table min-w-full text-sm text-left">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3">Number</th>
                        <th class="p-3">Type</th>
                        <th class="p-3">Branch</th>
                        <th class="p-3">Posted by</th>
                        <th class="p-3">Status</th>
                        <th class="p-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                        <tr class="border-t">
                            <td data-label="Number" class="p-3">
                                <a href="{{ route('transactions.show', $transaction) }}" class="text-indigo-600 hover:underline">
                                    {{ $transaction->transaction_number }}
                                </a>
                            </td>
                            <td data-label="Type" class="p-3"><span class="record-type" data-type="{{ $transaction->transaction_type }}">{{ $transaction->transaction_type }}</span></td>
                            <td data-label="Branch" class="p-3">{{ $transaction->shift->branch->name }}</td>
                            <td data-label="Posted by" class="p-3">{{ $transaction->postedBy?->name }}</td>
                            <td data-label="Status" class="p-3"><span class="record-status" data-status="{{ $transaction->status }}">{{ $transaction->status }}</span></td>
                            <td data-label="Total" class="p-3 text-right">
                                ₱{{ number_format($transaction->items->sum(fn ($item) => $item->quantity * $item->unit_price), 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="py-8 text-center text-gray-500" colspan="6">No transactions yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $transactions->links() }}</div>
    </div>
</x-app-layout>
