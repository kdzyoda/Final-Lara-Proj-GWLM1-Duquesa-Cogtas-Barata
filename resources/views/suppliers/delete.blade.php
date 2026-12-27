<button type="button" class="ml-3 text-red-700 hover:underline"
        x-data x-on:click="$dispatch('open-modal', 'delete-supplier-{{ $supplier->id }}')">
    Delete
</button>

<x-modal name="delete-supplier-{{ $supplier->id }}" maxWidth="md" focusable>
    <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" class="p-6 text-left whitespace-normal"
          role="dialog" aria-modal="true" aria-labelledby="delete-title-{{ $supplier->id }}">
        @csrf
        @method('DELETE')
        <h2 id="delete-title-{{ $supplier->id }}" class="text-lg font-semibold text-gray-900 break-words">
            Delete {{ $supplier->name }} ({{ $supplier->code }})?
        </h2>
        <p class="mt-2 text-gray-600">This permanently removes the supplier and its contact details.</p>
        <div class="mt-6 flex justify-end gap-3">
            <x-secondary-button x-on:click="$dispatch('close')">Cancel</x-secondary-button>
            <x-danger-button>Delete supplier</x-danger-button>
        </div>
    </form>
</x-modal>
