<button type="button" class="ml-3 text-red-700 hover:underline"
        x-data x-on:click="$dispatch('open-modal', 'delete-product-{{ $product->id }}')">
    Delete
</button>

<x-modal name="delete-product-{{ $product->id }}" maxWidth="md" focusable>
    <div class="p-6 text-left whitespace-normal" role="dialog" aria-modal="true"
         aria-labelledby="delete-title-{{ $product->id }}">
        <h2 id="delete-title-{{ $product->id }}" class="text-lg font-semibold text-gray-900">
            Delete {{ $product->name }} ({{ $product->sku }})?
        </h2>

        @if ($product->branch_stocks_exists || $product->transaction_items_exists)
            <p class="mt-2 text-gray-600">
                This product is linked to branch stock or transactions and cannot be deleted.
            </p>
            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">Close</x-secondary-button>
            </div>
        @else
            <p class="mt-2 text-gray-600">This permanently removes the product from the catalog.</p>
            <form method="POST" action="{{ route('products.destroy', $product) }}" class="mt-6 flex justify-end gap-3">
                @csrf
                @method('DELETE')
                <x-secondary-button x-on:click="$dispatch('close')">Cancel</x-secondary-button>
                <x-danger-button>Delete product</x-danger-button>
            </form>
        @endif
    </div>
</x-modal>
