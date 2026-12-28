<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Measurement Unit Details</h2>
    </x-slot>

    <div class="store-page record-details max-w-3xl space-y-5">
        <a href="{{ route('measurement-units.index') }}" class="text-sm text-indigo-700 hover:underline">&larr; Back to Units</a>
        <section class="bg-white rounded-lg shadow-sm">
            <div class="flex flex-wrap justify-between items-center gap-3 p-6">
                <h1 class="text-2xl font-semibold text-gray-900 break-words">{{ $unit->name }} ({{ $unit->abbreviation }})</h1>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('measurement-units.edit', $unit) }}" class="rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">Edit Unit</a>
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
                    <li class="px-6 py-5 text-sm text-gray-500">No products use this unit.</li>
                @endforelse
            </ul>
        </section>
        {{ $products->links() }}
        @if (auth()->user()->isAdmin() && $products->total())
            <p class="text-sm text-gray-600">This unit cannot be deleted while products use it.</p>
        @endif
    </div>
</x-app-layout>
