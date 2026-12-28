<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Shifts</h2>
        <p class="text-sm">Open, close and review store shifts.</p>
    </x-slot>

    <div class="store-page">
        <form method="POST" action="{{ route('shifts.store') }}" class="mb-4">
            @csrf
            <x-primary-button>Open new shift</x-primary-button>
        </form>

        <div class="bg-white shadow rounded-lg overflow-x-auto">
            <table class="store-table min-w-full text-sm text-left">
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
                    @forelse ($shifts as $shift)
                        <tr class="border-t">
                            <td data-label="Shift number" class="p-3">
                                <a href="{{ route('shifts.show', $shift) }}" class="text-indigo-600 hover:underline">{{ $shift->shift_number }}</a>
                            </td>
                            <td data-label="Branch" class="p-3">{{ $shift->branch->name }}</td>
                            <td data-label="Opened by" class="p-3">{{ $shift->user->name }}</td>
                            <td data-label="Transactions" class="p-3">{{ $shift->transactions_count }}</td>
                            <td data-label="Status" class="p-3"><span class="record-status" data-status="{{ $shift->status }}">{{ $shift->status }}</span></td>
                            <td data-label="Action" class="p-3">
                                @if ($shift->status === 'open')
                                    <form method="POST" action="{{ route('shifts.close', $shift) }}"
                                          onsubmit="return confirm('Close this shift?')">
                                        @csrf
                                        @method('PATCH')
                                        <button class="row-close">Close</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td class="py-8 text-center text-gray-500" colspan="6">No shifts yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $shifts->links() }}</div>
    </div>
</x-app-layout>
