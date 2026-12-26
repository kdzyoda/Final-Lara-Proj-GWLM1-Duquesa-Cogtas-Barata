<button type="button" class="ml-3 text-red-700 hover:underline"
        x-data x-on:click="$dispatch('open-modal', 'delete-unit-{{ $unit->id }}')">Delete</button>

<x-modal name="delete-unit-{{ $unit->id }}" maxWidth="md" focusable>
    <form method="POST" action="{{ route('measurement-units.destroy', $unit) }}" role="dialog" aria-modal="true"
          aria-labelledby="delete-title-{{ $unit->id }}" class="p-6 text-left whitespace-normal">
        @csrf
        @method('DELETE')
        <h2 id="delete-title-{{ $unit->id }}" class="text-lg font-semibold text-gray-900 break-words">
            Delete {{ $unit->name }} ({{ $unit->abbreviation }})?
        </h2>
        <p class="mt-2 text-gray-600">This permanently removes the unit from the product form.</p>
        <div class="mt-6 flex justify-end gap-3">
            <x-secondary-button x-on:click="$dispatch('close')">Cancel</x-secondary-button>
            <x-danger-button>Delete unit</x-danger-button>
        </div>
    </form>
</x-modal>
