<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $unit->exists ? 'Edit Measurement Unit' : 'Add Measurement Unit' }}</h2>
    </x-slot>

    <div class="store-page store-editor">
        <form method="POST" action="{{ $unit->exists ? route('measurement-units.update', $unit) : route('measurement-units.store') }}"
              class="store-form bg-white shadow-sm p-6 form-grid">
            <x-form-heading>{{ $unit->exists ? 'Edit Measurement Unit' : 'Add Measurement Unit' }}</x-form-heading>
            @csrf
            @if ($unit->exists)
                @method('PUT')
            @endif
            @if ($unit->products_count)
                <p class="rounded-md bg-amber-50 p-3 text-sm text-amber-900">
                    This change will update the label on {{ $unit->products_count }} {{ Str::plural('product', $unit->products_count) }}.
                    Stock quantities and prices will stay the same.
                </p>
            @endif
            <div>
                <x-input-label for="name" value="Unit Name" />
                <x-text-input id="name" name="name" :value="old('name', $unit->name)" placeholder="Kilogram" maxlength="50" class="mt-1 w-full" required />
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="abbreviation" value="Abbreviation" />
                <x-text-input id="abbreviation" name="abbreviation" :value="old('abbreviation', $unit->abbreviation)" placeholder="kg" maxlength="15" class="mt-1 w-full" required />
                <x-input-error :messages="$errors->get('abbreviation')" class="mt-1" />
                <p class="mt-2 text-sm text-gray-500">Shown next to stock quantities and reorder levels.</p>
            </div>
            <div class="col-span-full flex flex-wrap items-center justify-end gap-4">
                <a href="{{ route('measurement-units.index') }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
                <x-primary-button>{{ $unit->exists ? 'Save Changes' : 'Add Unit' }}</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
