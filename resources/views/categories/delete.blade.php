<button type="button" class="ml-3 text-red-700 hover:underline"
        x-data x-on:click="$dispatch('open-modal', 'delete-category-{{ $category->id }}')">Delete</button>

<x-modal name="delete-category-{{ $category->id }}" maxWidth="md" focusable>
    <form method="POST" action="{{ route('categories.destroy', $category) }}" role="dialog" aria-modal="true"
          aria-labelledby="delete-title-{{ $category->id }}" class="p-6 text-left whitespace-normal">
        @csrf
        @method('DELETE')
        <h2 id="delete-title-{{ $category->id }}" class="text-lg font-semibold text-gray-900 break-words">
            Delete {{ $category->name }}?
        </h2>
        <p class="mt-2 text-gray-600">You can restore this category from Deleted categories.</p>
        <div class="mt-6 flex justify-end gap-3">
            <x-secondary-button x-on:click="$dispatch('close')">Cancel</x-secondary-button>
            <x-danger-button>Delete category</x-danger-button>
        </div>
    </form>
</x-modal>
