<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Add Product to Branch</h2>
    </x-slot>

    <div class="store-page store-editor space-y-5">
        <a href="{{ route('branch-stocks.index') }}" class="text-sm font-medium text-indigo-700 hover:underline">
            &larr; Back to Branch Stock
        </a>
        <div class="store-form bg-white shadow-sm p-6 space-y-4">
            <x-form-heading>Add Product to Branch</x-form-heading>
            @if ($branch)
                <form method="GET" action="{{ route('branch-stocks.create') }}">
                    <x-input-label for="branch_id" value="Branch" />
                    <select id="branch_id" name="branch_id" class="w-full mt-1 rounded-md border-gray-300 shadow-sm"
                            onchange="this.form.requestSubmit()">
                        @foreach ($branches as $option)
                            <option value="{{ $option->id }}" @selected($option->is($branch))>{{ $option->name }}</option>
                        @endforeach
                    </select>
                    <noscript><x-primary-button class="mt-2">Show available products</x-primary-button></noscript>
                    <x-input-error :messages="$errors->get('branch_id')" class="mt-1" />
                </form>
                <x-input-error :messages="$errors->get('product_id')" />
                @if ($products->isEmpty())
                    <p class="text-sm text-gray-600">There are no additional products to track at this branch.</p>
                    <a href="{{ route('products.create') }}" class="inline-block text-sm font-medium text-indigo-700 hover:underline">+ Create a new product</a>
                @else
                    <form method="POST" action="{{ route('branch-stocks.store') }}" class="space-y-5">
                        @csrf
                        <input type="hidden" name="branch_id" value="{{ $branch->id }}">
                        <div>
                            <x-input-label for="product_id" value="Product" />
                            <select id="product_id" name="product_id" required class="w-full mt-1 rounded-md border-gray-300 shadow-sm">
                                <option value="">Choose a product</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>{{ $product->name }} ({{ $product->sku }}) · {{ $product->unit->name }} ({{ $product->unit->abbreviation }})</option>
                                @endforeach
                            </select>
                        </div>
                        <p class="text-sm text-gray-600">New stock starts at zero. Record a receiving transaction to add units.</p>
                        @include('branch-stocks.level', ['level' => 0])
                        <x-primary-button>Add Product to Branch</x-primary-button>
                    </form>
                @endif
            @else
                <p class="text-gray-600">An active branch is required to start tracking stock.</p>
            @endif
        </div>
    </div>
</x-app-layout>
