<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $shift->shift_number }}</h2>
    </x-slot>

    <div class="store-page record-details space-y-4">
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

        @can('delete-records')
            <div class="flex gap-4">
                <a href="{{ route('shifts.edit', $shift) }}" class="text-indigo-600 hover:underline">Edit</a>

                <form method="POST" action="{{ route('shifts.destroy', $shift) }}"
                    onsubmit="return confirm('Delete this shift?')">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-600 hover:underline">Delete</button>
                </form>
            </div>
        @endcan

        <a href="{{ route('shifts.index') }}" class="text-indigo-600 hover:underline">← Back to shifts</a>
    </div>
</x-app-layout>
