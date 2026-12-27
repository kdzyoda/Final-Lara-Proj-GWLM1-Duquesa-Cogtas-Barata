<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">New Transaction</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto py-6 px-4">
        <form method="POST" action="{{ route('transactions.store') }}" class="bg-white shadow rounded-lg p-6 space-y-4">
            @csrf

            @if ($errors->any())
                <ul class="text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <label class="block">Type
                <select name="transaction_type" class="block w-full rounded-md border-gray-300">
                    @foreach (['sale' => 'Sale', 'stock_in' => 'Stock in', 'adjustment' => 'Adjustment'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('transaction_type') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>

            <label class="block">Shift / Branch
                <select name="shift_id" class="block w-full rounded-md border-gray-300">
                    <option value="">Select a shift</option>
                    @foreach ($shifts as $shift)
                        <option value="{{ $shift->id }}" @selected(old('shift_id') == $shift->id)>
                            {{ $shift->shift_number }} ({{ $shift->branch->name }})
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="block">Product
                <select name="items[0][product_id]" class="block w-full rounded-md border-gray-300">
                    <option value="">Select a product</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" @selected(old('items.0.product_id') == $product->id)>
                            {{ $product->name }} (₱{{ number_format($product->selling_price, 2) }})
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="block">Quantity
                <input type="number" name="items[0][quantity]" min="1" value="{{ old('items.0.quantity', 1) }}"
                       class="block w-full rounded-md border-gray-300">
            </label>

            <x-primary-button>Save transaction</x-primary-button>
        </form>
    </div>
</x-app-layout>
