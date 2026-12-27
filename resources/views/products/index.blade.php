<x-app-layout>
    <x-slot name="header">
        <h2>Products</h2>
        <p>Manage and maintain your product inventory.</p>
    </x-slot>

    <div class="product-catalog">
        <form method="GET" action="{{ route('products.index') }}" class="product-toolbar" role="search">
            @can('delete-records')
                <a href="{{ route('products.create') }}" class="product-add">+ Add Product</a>
            @endcan

            <label for="product-search" class="sr-only">Search by product name, SKU or category</label>
            <input id="product-search" type="search" name="search" value="{{ $search }}"
                   placeholder="Search name, SKU or category...">

            <label for="product-category" class="sr-only">Filter products by category</label>
            <select id="product-category" name="category_id">
                <option value="">All Categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($categoryId === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>

            <button type="submit">Search</button>
            <a href="{{ route('products.index') }}" class="product-clear">Clear</a>
        </form>

        <div class="product-table">
            <table aria-label="Product inventory">
                <thead>
                    <tr>
                        <th scope="col">SKU</th>
                        <th scope="col">Name</th>
                        <th scope="col">Category</th>
                        <th scope="col">Unit</th>
                        <th scope="col">Price</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $product->sku }}</td>
                            <td>{{ $product->name }}</td>
                            <td>
                                <span class="product-badge" data-category="{{ $product->category->name }}">
                                    {{ $product->category->name }}
                                </span>
                            </td>
                            <td><abbr class="no-underline" title="{{ $product->unit->name }}">{{ $product->unit->abbreviation }}</abbr></td>
                            <td>₱{{ number_format($product->selling_price, 2) }}</td>
                            <td>
                                <div class="product-actions">
                                    <a href="{{ route('products.show', ['product' => $product] + request()->only('search', 'category_id', 'page')) }}"
                                       aria-label="View {{ $product->name }}">View</a>
                                    @can('delete-records')
                                        <a href="{{ route('products.edit', $product) }}" aria-label="Edit {{ $product->name }}">Edit</a>
                                        @include('products.delete')
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-gray-500">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $products->onEachSide(1)->links() }}
    </div>

    @push('scripts')
        <link rel="stylesheet" href="https://fonts.bunny.net/css?family=figtree:700,800&display=swap">
    @endpush
</x-app-layout>
