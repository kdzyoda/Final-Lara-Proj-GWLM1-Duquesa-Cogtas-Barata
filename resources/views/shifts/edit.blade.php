<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit {{ $shift->shift_number }}</h2>
    </x-slot>

    <div class="max-w-xl mx-auto py-6 px-4">
        <form method="POST" action="{{ route('shifts.update', $shift) }}" class="bg-white shadow rounded-lg p-6 space-y-4">
            @csrf
            @method('PUT')

            <label class="block">Status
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

            <x-primary-button>Update shift</x-primary-button>
        </form>
    </div>
</x-app-layout>
