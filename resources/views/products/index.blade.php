<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Products</h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @can('delete-records')
            <a href="{{ route('products.create') }}" class="inline-block mb-4 px-4 py-2 bg-gray-800 text-white rounded-md">+ Add Product</a>
        @endcan

        <form method="GET" action="{{ route('products.index') }}" class="flex gap-2 mb-4">
            <input type="text" name="search" value="{{ $search }}"
                   placeholder="Search name, SKU or category"
                   class="w-full max-w-sm rounded-md border-gray-300 shadow-sm">
            <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md">Search</button>
            <a href="{{ route('products.index') }}" class="px-4 py-2 border rounded-md bg-white">Clear</a>
        </form>

        <div class="bg-white shadow-sm rounded-lg overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left">
                    <tr>
                        <th class="px-4 py-3">SKU</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Category</th>
                        <th class="px-4 py-3">Unit</th>
                        <th class="px-4 py-3 text-right">Price</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($products as $product)
                        <tr>
                            <td class="px-4 py-3">{{ $product->sku }}</td>
                            <td class="px-4 py-3">{{ $product->name }}</td>
                            <td class="px-4 py-3">{{ $product->category->name }}</td>
                            <td class="px-4 py-3"><abbr class="no-underline" title="{{ $product->unit->name }}">{{ $product->unit->abbreviation }}</abbr></td>
                            <td class="px-4 py-3 text-right">₱{{ number_format($product->selling_price, 2) }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('products.show', ['product' => $product] + request()->only('search', 'page')) }}"
                                   class="mr-3 text-indigo-600 hover:underline" aria-label="View {{ $product->name }}">View</a>
                                @can('delete-records')
                                    <a href="{{ route('products.edit', $product) }}" class="text-indigo-600 hover:underline">Edit</a>
                                    @include('products.delete')
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $products->links() }}</div>
    </div>
</x-app-layout>
