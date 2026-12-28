<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit {{ $shift->shift_number }}</h2>
    </x-slot>

    <div class="store-page store-editor">
        <form method="POST" action="{{ route('shifts.update', $shift) }}" class="store-form bg-white shadow-sm p-6 space-y-4">
            <x-form-heading>Edit {{ $shift->shift_number }}</x-form-heading>
            @csrf
            @method('PUT')

            <label class="block md:w-1/2">Status
                <select name="status" class="block w-full rounded-md border-gray-300">
                    <option value="open" @selected(old('status', $shift->status) === 'open')>Open</option>
                    <option value="closed" @selected(old('status', $shift->status) === 'closed')>Closed</option>
                </select>
            </label>
            <x-input-error :messages="$errors->get('status')" />

            <label class="block">
                <input type="checkbox" name="reviewed" value="1" @checked($shift->reviewed_by)>
                Mark as reviewed by me
            </label>

            <div class="flex justify-end">
                <x-primary-button>Update shift</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
