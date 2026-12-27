<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800">Measurement Units</h2>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('measurement-units.create') }}" class="rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">+ Add Unit</a>
            @endif
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 py-6 sm:px-6 lg:px-8 space-y-5">
        <form method="GET" action="{{ route('measurement-units.index') }}" class="flex flex-wrap items-center gap-2">
            <label for="search" class="sr-only">Search units by name or abbreviation</label>
            <x-text-input id="search" type="search" name="search" :value="$search" placeholder="Search by name or abbreviation" class="w-full sm:w-80" />
            <button type="submit" class="rounded-md bg-gray-800 px-4 py-2 text-white hover:bg-gray-700">Search</button>
            <a href="{{ route('measurement-units.index') }}" class="rounded-md border bg-white px-4 py-2">Clear</a>
        </form>

        <div class="bg-white rounded-lg shadow-sm overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-700">
                    <tr>
                        <th scope="col" class="px-5 py-3">Unit</th>
                        <th scope="col" class="px-5 py-3">Abbreviation</th>
                        <th scope="col" class="px-5 py-3 text-right">Products</th>
                        <th scope="col" class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($units as $unit)
                        <tr>
                            <th scope="row" class="px-5 py-4 font-medium text-gray-900">{{ $unit->name }}</th>
                            <td class="px-5 py-4">{{ $unit->abbreviation }}</td>
                            <td class="px-5 py-4 text-right tabular-nums">{{ $unit->products_count }}</td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('measurement-units.show', $unit) }}" class="text-indigo-700 hover:underline">View</a>
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('measurement-units.edit', $unit) }}" class="ml-3 text-indigo-700 hover:underline">Edit</a>
                                    @if (! $unit->products_count)
                                        @include('measurement-units.delete')
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-gray-500">No measurement units found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $units->links() }}
    </div>
</x-app-layout>
