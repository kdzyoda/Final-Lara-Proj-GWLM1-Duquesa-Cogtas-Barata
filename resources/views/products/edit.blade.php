<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Product</h2>
    </x-slot>

    <div class="store-page store-editor">
        <form method="POST" action="{{ route('products.update', $product) }}" class="store-form bg-white shadow-sm p-6 form-grid">
            <x-form-heading>Edit Product</x-form-heading>
            @csrf
            @method('PUT')

            @foreach (['sku' => 'SKU', 'barcode' => 'Barcode', 'name' => 'Name', 'selling_price' => 'Selling Price'] as $field => $label)
                <div>
                    <label for="{{ $field }}" class="block text-sm font-medium text-gray-700">{{ $label }}</label>
                    <input id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $product->$field) }}"
                           @if ($field === 'selling_price') type="number" step="0.01" min="0" @else type="text" @endif
                           class="mt-1 w-full rounded-md border-gray-300 shadow-sm" required>
                    @error($field)
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            @include('products.category-select')
            @include('products.unit-select')

            <div class="col-span-full flex justify-end gap-2">
                <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md">Update</button>
                <a href="{{ route('products.index') }}" class="px-4 py-2 border rounded-md">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>
