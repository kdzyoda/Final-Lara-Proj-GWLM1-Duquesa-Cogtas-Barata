<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Transactions</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-6 px-4">
        <form method="GET" action="{{ route('transactions.index') }}" class="flex gap-2 mb-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search number"
           class="flex-1 rounded-md border-gray-300">

        <select name="type" class="rounded-md border-gray-300 pr-10">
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
            <table class="min-w-full text-sm text-left">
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
                            <td class="p-3">
                            <a href="{{ route('transactions.show', $transaction) }}" class="text-indigo-600 hover:underline">
                            {{ $transaction->transaction_number }}
                            </a>
                            </td>
                            <td class="p-3">{{ $transaction->transaction_type }}</td>
                            <td class="p-3">{{ $transaction->shift->branch->name }}</td>
                            <td class="p-3">{{ $transaction->postedBy?->name }}</td>
                            <td class="p-3">{{ $transaction->status }}</td>
                            <td class="p-3 text-right">
                                ₱{{ number_format($transaction->items->sum(fn ($item) => $item->quantity * $item->unit_price), 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="p-3" colspan="6">No transactions yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $transactions->links() }}</div>
    </div>
</x-app-layout>
