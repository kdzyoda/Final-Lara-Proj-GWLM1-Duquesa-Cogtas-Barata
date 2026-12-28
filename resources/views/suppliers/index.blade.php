<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800">Suppliers</h2>
                <p class="text-sm">Manage the companies that supply your stores.</p>
            </div>
            @if ($isAdmin)
                <a href="{{ route('suppliers.create') }}" class="rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
                    + Add Supplier
                </a>
            @endif
        </div>
    </x-slot>

    <div class="store-page space-y-5">
        <form method="GET" action="{{ route('suppliers.index') }}" class="store-filters" role="search">
            <label for="search" class="sr-only">Search suppliers by name or code</label>
            <x-text-input id="search" name="search" type="search" :value="$search"
                          placeholder="Search by name or code" class="w-full sm:max-w-sm" />
            <button type="submit" class="rounded-md bg-gray-800 px-4 py-2 text-white hover:bg-gray-700">Search</button>
            <a href="{{ route('suppliers.index') }}" class="rounded-md border bg-white px-4 py-2">Clear</a>
        </form>

        <div class="bg-white rounded-lg shadow-sm overflow-x-auto">
            <table class="store-table min-w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-700">
                    <tr>
                        <th scope="col" class="px-5 py-3">Code</th>
                        <th scope="col" class="px-5 py-3">Supplier</th>
                        @if ($isAdmin)
                            <th scope="col" class="px-5 py-3">Contact</th>
                            <th scope="col" class="px-5 py-3">Status</th>
                            <th scope="col" class="px-5 py-3 text-right">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($suppliers as $supplier)
                        <tr>
                            <td data-label="Code" class="px-5 py-4 whitespace-nowrap text-gray-600">{{ $supplier->code }}</td>
                            <th data-label="Supplier" scope="row" class="px-5 py-4 font-medium text-gray-900 break-words">{{ $supplier->name }}</th>
                            @if ($isAdmin)
                                <td data-label="Contact" class="px-5 py-4">
                                    {{ $supplier->contact_person ?? '—' }}
                                    <span class="block text-gray-500">{{ $supplier->phone }}</span>
                                </td>
                                <td data-label="Status" class="px-5 py-4">
                                    @include('suppliers.status')
                                </td>
                                <td data-label="Actions" class="row-actions px-5 py-4 text-right whitespace-nowrap">
                                    <a class="hover:underline" href="{{ route('suppliers.show', $supplier) }}">View</a>
                                    <a class="ml-3 hover:underline" href="{{ route('suppliers.edit', $supplier) }}">Edit</a>
                                    @if (! $supplier->supplied_transactions_exists)
                                        @include('suppliers.delete')
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin ? 5 : 2 }}" class="px-5 py-8 text-center text-gray-500">No suppliers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $suppliers->links() }}
    </div>
</x-app-layout>
