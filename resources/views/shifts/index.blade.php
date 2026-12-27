<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Shifts</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-6 px-4">
        <form method="POST" action="{{ route('shifts.store') }}" class="mb-4">
            @csrf
            <x-primary-button>Open new shift</x-primary-button>
        </form>

        <div class="bg-white shadow rounded-lg overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3">Shift number</th>
                        <th class="p-3">Branch</th>
                        <th class="p-3">Opened by</th>
                        <th class="p-3">Transactions</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($shifts as $shift)
                        <tr class="border-t">
                            <td class="p-3">
                                <a href="{{ route('shifts.show', $shift) }}" class="text-indigo-600 hover:underline">{{ $shift->shift_number }}</a>
                            </td>
                            <td class="p-3">{{ $shift->branch->name }}</td>
                            <td class="p-3">{{ $shift->user->name }}</td>
                            <td class="p-3">{{ $shift->transactions_count }}</td>
                            <td class="p-3">{{ $shift->status }}</td>
                            <td class="p-3">
                                @if ($shift->status === 'open')
                                    <form method="POST" action="{{ route('shifts.close', $shift) }}"
                                          onsubmit="return confirm('Close this shift?')">
                                        @csrf
                                        @method('PATCH')
                                        <button class="text-red-600">Close</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $shifts->links() }}</div>
    </div>
</x-app-layout>
