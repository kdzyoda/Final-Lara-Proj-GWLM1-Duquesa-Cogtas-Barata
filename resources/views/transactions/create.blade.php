<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $transaction->exists ? 'Edit Transaction' : 'New Transaction' }}</h2>
    </x-slot>

    <div class="store-page store-editor">
        <form method="POST" action="{{ $transaction->exists ? route('transactions.update', $transaction) : route('transactions.store') }}" class="store-form bg-white shadow-sm p-6 space-y-4">
            <x-form-heading>{{ $transaction->exists ? 'Edit Transaction' : 'New Transaction' }}</x-form-heading>
            @csrf
            @if ($transaction->exists)
                @method('PUT')
            @endif

            @if ($errors->any())
                <ul class="text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <label class="block">Type <span class="text-red-600">*</span>
                <select name="transaction_type" class="block w-full rounded-md border-gray-300">
                    @foreach (['sale' => 'Sale', 'stock_in' => 'Stock in', 'adjustment' => 'Adjustment'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('transaction_type', $transaction->transaction_type) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>

            <label class="block">Shift / Branch <span class="text-red-600">*</span>
                <select name="shift_id" class="block w-full rounded-md border-gray-300">
                    <option value="">Select a shift</option>
                    @foreach ($shifts as $shift)
                        <option value="{{ $shift->id }}" @selected(old('shift_id', $transaction->shift_id) == $shift->id)>
                            {{ $shift->shift_number }} ({{ $shift->branch->name }})
                        </option>
                    @endforeach
                </select>
            </label>

            <p>Product and quantity <span class="text-red-600">*</span></p>
            <div id="items" class="space-y-2">
                @foreach (old('items', $transaction->exists ? $transaction->items->toArray() : [['product_id' => '', 'quantity' => 1]]) as $i => $item)
                    <div class="item-row">
                        <select aria-label="Product" name="items[{{ $i }}][product_id]" class="product rounded-md border-gray-300">
                            <option value="">Select a product</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" data-price="{{ $product->selling_price }}"
                                        @selected(($item['product_id'] ?? '') == $product->id)>
                                    {{ $product->name }} (₱{{ number_format($product->selling_price, 2) }})
                                </option>
                            @endforeach
                        </select>
                        <input type="number" aria-label="Quantity" name="items[{{ $i }}][quantity]" min="1"
                               value="{{ $item['quantity'] ?? 1 }}" class="quantity rounded-md border-gray-300">
                        <span class="subtotal text-right">₱0.00</span>
                        <button type="button" class="remove text-red-600">Remove</button>
                    </div>
                @endforeach
            </div>

            <button type="button" id="add-item" class="text-indigo-600">+ Add product</button>

            <p class="text-right text-lg font-semibold">Total: <span id="total">₱0.00</span></p>

            <x-primary-button>Save transaction</x-primary-button>
        </form>
    </div>

    @push('scripts')
        <script>
            const items = document.getElementById('items');
            let nextIndex = Date.now(); // keeps new input names unique

            function updateTotals() {
                let total = 0;

                items.querySelectorAll('.item-row').forEach(row => {
                    const select = row.querySelector('.product');
                    const price = Number(select.selectedOptions[0].dataset.price || 0);
                    const quantity = Number(row.querySelector('.quantity').value);
                    const subtotal = price * quantity;

                    row.querySelector('.subtotal').textContent = '₱' + subtotal.toFixed(2);
                    total += subtotal;
                });

                document.getElementById('total').textContent = '₱' + total.toFixed(2);
            }

            document.getElementById('add-item').addEventListener('click', () => {
                const row = items.querySelector('.item-row').cloneNode(true);
                const index = nextIndex++;

                row.querySelector('.product').name = `items[${index}][product_id]`;
                row.querySelector('.product').value = '';
                row.querySelector('.quantity').name = `items[${index}][quantity]`;
                row.querySelector('.quantity').value = 1;

                items.appendChild(row);
                updateTotals();
            });

            items.addEventListener('click', event => {
                const isRemove = event.target.classList.contains('remove');

                if (isRemove && items.querySelectorAll('.item-row').length > 1) {
                    event.target.closest('.item-row').remove();
                    updateTotals();
                }
            });

            items.addEventListener('input', updateTotals);
            updateTotals();
        </script>
    @endpush
</x-app-layout>
