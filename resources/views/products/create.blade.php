<x-app-layout>
    <x-slot name="header">
        <h2>Add Product</h2>
    </x-slot>

    <form method="POST" action="{{ route('products.store') }}" class="product-create" aria-labelledby="product-create-title">
        @csrf

        <div class="product-create-heading">
            <svg class="product-box" viewBox="0 0 64 64" fill="none" stroke="currentColor"
                 stroke-linejoin="round" stroke-width="3" aria-hidden="true">
                <path d="m3 16 18-11 11 6 11-6 18 11v29L32 61 3 45z"/>
                <path d="m3 16 29 16 29-16M32 32v29M17 36V24l15-13 15 13v10l-8 5"/>
            </svg>
            <div>
                <h3 id="product-create-title">Add New Product</h3>
                <p>Register a new product to your inventory.</p>
            </div>
            <svg class="product-waves" viewBox="0 0 300 126" preserveAspectRatio="none" aria-hidden="true">
                <path fill="#e6f5f5" d="M0 126c48-64 104 8 144-52S237-18 300 12v114Z"/>
                <path fill="#ceebef" d="M95 126c66-22 42-86 111-105 38-11 68-2 94 13v92Z"/>
            </svg>
        </div>

        <div class="product-create-fields">
            @foreach ([
                'sku' => ['SKU', 'e.g., COF-005'],
                'barcode' => ['Barcode', 'Enter 8–14 digits'],
                'name' => ['Name', 'Enter product name'],
                'selling_price' => ['Selling Price', 'Enter selling price'],
            ] as $field => [$label, $placeholder])
                <div>
                    <label for="{{ $field }}">{{ $label }}</label>
                    <input id="{{ $field }}" name="{{ $field }}" value="{{ old($field) }}"
                           placeholder="{{ $placeholder }}" required
                           @if ($field === 'selling_price')
                               type="number" step="0.01" min="0" max="999999.99"
                           @elseif ($field === 'barcode')
                               type="text" inputmode="numeric" pattern="[0-9]{8,14}" title="Enter 8 to 14 digits"
                           @else
                               type="text" maxlength="{{ $field === 'sku' ? 50 : 255 }}"
                           @endif
                           @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                    @error($field)
                        <p id="{{ $field }}-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            @include('products.category-select')
            @include('products.unit-select')
        </div>

        <div class="product-create-actions">
            <a href="{{ route('products.index') }}">Cancel</a>
            <button type="submit">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 3h14l4 4v14H3zM7 3v7h9V3M7 21v-7h10v7"/>
                </svg>
                Save Product
            </button>
        </div>
    </form>

    @push('scripts')
        <link rel="stylesheet" href="https://fonts.bunny.net/css?family=figtree:700,800&display=swap">
    @endpush
</x-app-layout>
