<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $category->exists ? 'Edit Category' : 'Add Category' }}</h2>
    </x-slot>

    <div class="store-page store-editor">
        <form action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}"
              method="POST" class="store-form bg-white shadow-sm p-6 form-grid">
            <x-form-heading>{{ $category->exists ? 'Edit Category' : 'Add Category' }}</x-form-heading>
            @csrf
            @if ($category->exists)
                @method('PUT')
            @endif
            <div>
                <x-input-label for="name" value="Category Name" />
                <x-text-input id="name" name="name" class="mt-1 w-full" :value="old('name', $category->name)" maxlength="100" required />
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>
            <div class="col-span-full">
                <x-input-label for="description" value="Description (optional)" />
                <textarea id="description" name="description" rows="3" maxlength="255"
                          class="mt-1 w-full rounded-md border-gray-300 shadow-sm">{{ old('description', $category->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="is_active" value="Status" />
                <select id="is_active" name="is_active" class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                    <option value="1" @selected(old('is_active', $category->is_active))>Active</option>
                    <option value="0" @selected(! old('is_active', $category->is_active))>Inactive</option>
                </select>
                <p class="mt-2 text-sm text-gray-500">Inactive categories keep their existing products and cannot be assigned to new ones.</p>
                <x-input-error :messages="$errors->get('is_active')" class="mt-1" />
            </div>
            <div class="col-span-full flex flex-wrap items-center justify-end gap-4">
                <a href="{{ route('categories.index') }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
                <x-primary-button>{{ $category->exists ? 'Save Changes' : 'Add Category' }}</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
