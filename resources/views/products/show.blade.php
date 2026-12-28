<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Product Details</h2>
    </x-slot>

    <div class="store-page record-details max-w-4xl space-y-5">
        <a href="{{ route('products.index', request()->only('search', 'category_id', 'page')) }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-indigo-700 hover:underline">
            <span aria-hidden="true">&larr;</span> Back to Products
        </a>

        <section class="bg-white rounded-lg shadow-sm" aria-labelledby="product-name">
            <div class="flex flex-wrap items-center justify-between gap-4 p-6">
                <div class="min-w-0">
                    <p class="text-sm text-gray-500 break-words">{{ $product->category->name }}</p>
                    <h1 id="product-name" class="mt-1 text-2xl font-semibold text-gray-900 break-words">{{ $product->name }}</h1>
                </div>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('products.edit', $product) }}" class="rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
                        Edit Product
                    </a>
                @endif
            </div>
            <dl class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4 border-t border-gray-100 p-6 text-sm">
                <div>
                    <dt class="text-gray-500">SKU</dt>
                    <dd class="mt-1 font-medium text-gray-900 break-all">{{ $product->sku }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500">Barcode</dt>
                    <dd class="mt-1 font-medium text-gray-900">{{ $product->barcode }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500">Measurement Unit</dt>
                    <dd class="mt-1 font-medium text-gray-900 break-words">{{ $product->unit->name }} ({{ $product->unit->abbreviation }})</dd>
                </div>
                <div>
                    <dt class="text-gray-500">Selling Price</dt>
                    <dd class="mt-1 font-semibold text-gray-900">₱{{ number_format($product->selling_price, 2) }}</dd>
                </div>
            </dl>
        </section>

        <section class="bg-white rounded-lg shadow-sm" aria-labelledby="stock-heading">
            <h2 id="stock-heading" class="p-6 text-lg font-semibold text-gray-900">Branch Stock</h2>
            @if ($branchStocks->isEmpty())
                <p class="px-6 pb-6 text-sm text-gray-600">No stock records are available for this product.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="store-table w-full text-sm text-left" aria-labelledby="stock-heading">
                        <thead class="bg-gray-50 text-gray-600 whitespace-nowrap">
                            <tr>
                                <th scope="col" class="px-6 py-3">Branch</th>
                                <th scope="col" class="px-4 py-3 text-right">On Hand</th>
                                <th scope="col" class="px-4 py-3 text-right">Reorder Level</th>
                                <th scope="col" class="px-6 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($branchStocks as $stock)
                                <tr>
                                    <th data-label="Branch" scope="row" class="px-6 py-4 font-medium text-gray-900">
                                        {{ $stock->branch->name }}
                                        <span class="block text-xs text-gray-500">{{ $stock->branch->code }}</span>
                                    </th>
                                    <td data-label="On hand" class="px-4 py-4 text-right tabular-nums whitespace-nowrap">{{ number_format($stock->quantity, 2) }} {{ $product->unit->abbreviation }}</td>
                                    <td data-label="Reorder level" class="px-4 py-4 text-right tabular-nums whitespace-nowrap">{{ number_format($stock->reorder_level, 2) }} {{ $product->unit->abbreviation }}</td>
                                    <td data-label="Status" class="px-6 py-4 whitespace-nowrap text-xs font-semibold">
                                        <x-stock-status :stock="$stock" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
