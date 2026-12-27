<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $shift->shift_number }}</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-6 px-4 space-y-4">
        <div class="bg-white shadow rounded-lg p-4">
            <p><strong>Branch:</strong> {{ $shift->branch->name }}</p>
            <p><strong>Opened by:</strong> {{ $shift->user->name }}</p>
            <p><strong>Status:</strong> {{ $shift->status }}</p>
            <p><strong>Total sales:</strong> ₱{{ number_format($totalSales, 2) }}</p>
        </div>

        <div class="bg-white shadow rounded-lg p-4">
            @forelse ($shift->transactions as $transaction)
                <p>
                    <a href="{{ route('transactions.show', $transaction) }}" class="text-indigo-600 hover:underline">
                        {{ $transaction->transaction_number }}
                    </a>
                    ({{ $transaction->transaction_type }})
                </p>
            @empty
                <p>No transactions in this shift yet.</p>
            @endforelse
        </div>

        <a href="{{ route('shifts.index') }}" class="text-indigo-600 hover:underline">← Back to shifts</a>
    </div>
</x-app-layout>
