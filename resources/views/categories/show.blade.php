<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Category Details</h2>
    </x-slot>

    <div class="store-page record-details max-w-3xl space-y-5">
        <a href="{{ route('categories.index') }}" class="text-sm text-indigo-700 hover:underline">&larr; Back to Categories</a>
        <section class="bg-white rounded-lg shadow-sm">
            <div class="flex flex-wrap justify-between items-center gap-3 p-6">
                <div class="min-w-0">
                    <p class="text-sm text-gray-500">{{ $category->is_active ? 'Active' : 'Inactive' }}</p>
                    <h1 class="mt-1 text-2xl font-semibold text-gray-900 break-words">{{ $category->name }}</h1>
                    @if ($category->description)
                        <p class="mt-2 text-sm text-gray-600 break-words">{{ $category->description }}</p>
                    @endif
                </div>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('categories.edit', $category) }}" class="rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">Edit Category</a>
                @endif
            </div>
            <h2 class="bg-gray-50 px-6 py-3 text-sm font-semibold text-gray-700">Products ({{ $products->total() }})</h2>
            <ul class="divide-y divide-gray-100">
                @forelse ($products as $product)
                    <li>
                        <a href="{{ route('products.show', $product) }}" class="flex items-center justify-between gap-3 px-6 py-4 text-sm hover:bg-gray-50">
                            <span class="font-medium text-indigo-700">{{ $product->name }}</span>
                            <span class="text-gray-500">{{ $product->sku }}</span>
                        </a>
                    </li>
                @empty
                    <li class="px-6 py-5 text-sm text-gray-500">No products are assigned to this category.</li>
                @endforelse
            </ul>
        </section>
        {{ $products->links() }}
        @if (auth()->user()->isAdmin() && $products->total())
            <p class="text-sm text-gray-600">To delete this category, move its products to another category first. You can also mark it inactive.</p>
        @endif
    </div>
</x-app-layout>
