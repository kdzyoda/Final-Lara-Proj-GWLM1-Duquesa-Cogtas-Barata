<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $transaction->transaction_number }}</h2>
    </x-slot>

    <div class="store-page record-details space-y-4">
        @error('stock')
            <p class="text-red-600">{{ $message }}</p>
        @enderror

        <div class="bg-white shadow rounded-lg p-4">
            <p><strong>Type:</strong> {{ $transaction->transaction_type }}</p>
            <p><strong>Branch:</strong> {{ $transaction->shift->branch->name }}</p>
            <p><strong>Shift:</strong> {{ $transaction->shift->shift_number }}</p>
            <p><strong>Posted by:</strong> {{ $transaction->postedBy?->name }}</p>
            <p><strong>Status:</strong> {{ $transaction->status }}</p>
        </div>

        <div class="bg-white shadow rounded-lg overflow-x-auto">
            <table class="store-table min-w-full text-sm text-left">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3">Product</th>
                        <th class="p-3 text-right">Quantity</th>
                        <th class="p-3 text-right">Unit price</th>
                        <th class="p-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaction->items as $item)
                        <tr class="border-t">
                            <td data-label="Product" class="p-3">{{ $item->product->name }}</td>
                            <td data-label="Quantity" class="p-3 text-right">{{ $item->quantity }}</td>
                            <td data-label="Unit price" class="p-3 text-right">₱{{ number_format($item->unit_price, 2) }}</td>
                            <td data-label="Subtotal" class="p-3 text-right">₱{{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="bg-white shadow rounded-lg p-4 space-y-2">
            <h3 class="font-semibold">Notes</h3>

            @foreach ($transaction->notes as $note)
                <div class="flex justify-between">
                    <p>{{ $note->note }} ({{ $note->user->name }})</p>
                    @can('delete-records')
                        <form method="POST" action="{{ route('notes.destroy', $note) }}" onsubmit="return confirm('Delete this note?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Delete</button>
                        </form>
                    @endcan
                </div>
            @endforeach

            <form method="POST" action="{{ route('notes.store', $transaction) }}" class="flex gap-2">
                @csrf
                <input type="text" name="note" maxlength="255" placeholder="Add a note" class="flex-1 rounded-md border-gray-300">
                <x-primary-button>Add</x-primary-button>
            </form>
            <x-input-error :messages="$errors->get('note')" />
        </div>

        @if ($transaction->status === 'posted')
            <a href="{{ route('transactions.edit', $transaction) }}" class="inline-block mr-4 text-indigo-600 hover:underline">Edit</a>
        @endif
        <a href="{{ route('transactions.index') }}" class="text-indigo-600 hover:underline">← Back to list</a>

        @if ($transaction->status === 'voided')
        @can('delete-records')
            <div x-data>
                <x-danger-button type="button" x-on:click="$dispatch('open-modal', 'delete-transaction')">
                    Delete
                </x-danger-button>
            </div>

            <x-modal name="delete-transaction" maxWidth="md" focusable>
                <form method="POST" action="{{ route('transactions.destroy', $transaction) }}" class="p-6" role="dialog" aria-modal="true" aria-labelledby="delete-transaction-title">
                    @csrf
                    @method('DELETE')

                    <h2 id="delete-transaction-title" class="text-lg font-semibold text-gray-900">Delete {{ $transaction->transaction_number }}?</h2>
                    <p class="mt-2 text-gray-600">This cannot be undone.</p>

                    <div class="mt-4 flex justify-end gap-2">
                        <x-secondary-button x-on:click="$dispatch('close')">Cancel</x-secondary-button>
                        <x-danger-button>Yes, delete</x-danger-button>
                    </div>
                </form>
            </x-modal>
        @endcan
        @endif

        @can('delete-records')
            @if ($transaction->status === 'posted')
                <form method="POST" action="{{ route('transactions.void', $transaction) }}"
                      onsubmit="return confirm('Void this transaction?')">
                    @csrf
                    @method('PATCH')
                    <x-danger-button>Void</x-danger-button>
                </form>
            @endif
        @endcan
    </div>
</x-app-layout>
