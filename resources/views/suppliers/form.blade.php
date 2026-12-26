<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $supplier->exists ? 'Edit Supplier' : 'Add Supplier' }}</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-6">
        <form method="POST" action="{{ $supplier->exists ? route('suppliers.update', $supplier) : route('suppliers.store') }}"
              class="bg-white rounded-lg shadow-sm p-6 space-y-6">
            @csrf
            @if ($supplier->exists)
                @method('PUT')
            @endif
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <x-input-label for="code" value="Supplier Code" />
                    <x-text-input id="code" name="code" class="mt-1 w-full uppercase" maxlength="30" required
                                  :value="old('code', $supplier->code)" placeholder="SUP-001" />
                    <x-input-error :messages="$errors->get('code')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="name" value="Supplier Name" />
                    <x-text-input id="name" name="name" class="mt-1 w-full" maxlength="150" required
                                  :value="old('name', $supplier->name)" />
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>
                <div class="sm:col-span-2">
                    <x-input-label for="is_active" value="Status" />
                    <select id="is_active" name="is_active" class="mt-1 w-full sm:w-1/2 rounded-md border-gray-300 shadow-sm">
                        <option value="1" @selected(old('is_active', $supplier->is_active))>Active</option>
                        <option value="0" @selected(! old('is_active', $supplier->is_active))>Inactive</option>
                    </select>
                    <p class="mt-2 text-sm text-gray-500">Inactive suppliers are hidden from staff. Existing transactions keep their supplier.</p>
                    <x-input-error :messages="$errors->get('is_active')" class="mt-1" />
                </div>
            </div>

            <fieldset class="border-t pt-4">
                <legend class="pr-3 text-sm font-semibold text-gray-700">Contact details (optional)</legend>
                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach ([
                        'contact_person' => ['Contact Person', 'text', 100],
                        'phone' => ['Phone', 'tel', 30],
                        'email' => ['Email', 'email', 150],
                        'address' => ['Address', 'text', 255],
                    ] as $field => [$label, $type, $limit])
                        <div>
                            <x-input-label :for="$field" :value="$label" />
                            <x-text-input :id="$field" :name="$field" :type="$type" :maxlength="$limit"
                                          :value="old($field, $supplier->$field)" class="mt-1 w-full" />
                            <x-input-error :messages="$errors->get($field)" class="mt-1" />
                        </div>
                    @endforeach
                </div>
            </fieldset>

            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('suppliers.index') }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
                <x-primary-button>{{ $supplier->exists ? 'Save Changes' : 'Add Supplier' }}</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
