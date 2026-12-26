<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800">{{ $deleted ? 'Deleted categories' : 'Categories' }}</h2>
            @if ($isAdmin && ! $deleted)
                <a href="{{ route('categories.create') }}" class="rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">+ Add Category</a>
            @endif
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 py-6 sm:px-6 lg:px-8 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <form method="GET" action="{{ route('categories.index') }}" class="flex flex-wrap items-center gap-2">
                @if ($deleted)
                    <input type="hidden" name="deleted" value="1">
                @endif
                <label for="search" class="sr-only">Search categories by name</label>
                <x-text-input id="search" type="search" name="search" :value="$search" placeholder="Search by category name" class="w-full sm:w-72" />
                <button type="submit" class="rounded-md bg-gray-800 px-4 py-2 text-white hover:bg-gray-700">Search</button>
                <a href="{{ route('categories.index', $deleted ? ['deleted' => 1] : []) }}" class="rounded-md border bg-white px-4 py-2">Clear</a>
            </form>
            @if ($isAdmin)
                <a class="text-sm text-indigo-700 hover:underline" href="{{ route('categories.index', $deleted ? [] : ['deleted' => 1]) }}">
                    {{ $deleted ? 'Back to Categories' : 'Deleted categories' }}
                </a>
            @endif
        </div>

        <div class="bg-white rounded-lg shadow-sm overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-700">
                    <tr>
                        <th scope="col" class="px-5 py-3">Category</th>
                        @unless ($deleted)
                            <th scope="col" class="px-5 py-3 text-right">Products</th>
                        @endunless
                        @if ($isAdmin)
                            <th scope="col" class="px-5 py-3">{{ $deleted ? 'Deleted on' : 'Status' }}</th>
                        @endif
                        <th scope="col" class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($categories as $category)
                        <tr>
                            <th scope="row" class="px-5 py-4 font-medium text-gray-900">
                                {{ $category->name }}
                                @if ($category->description)
                                    <span class="block mt-1 font-normal text-gray-500">{{ $category->description }}</span>
                                @endif
                            </th>
                            @if ($deleted)
                                <td class="px-5 py-4 whitespace-nowrap">{{ $category->deleted_at->format('M j, Y') }}</td>
                                <td class="px-5 py-4 text-right">
                                    <form method="POST" action="{{ route('categories.restore', $category) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-indigo-700 hover:underline">Restore</button>
                                    </form>
                                </td>
                            @else
                                <td class="px-5 py-4 text-right tabular-nums">{{ $category->products_count }}</td>
                                @if ($isAdmin)
                                    <td class="px-5 py-4">
                                        <span @class([
                                            'rounded-full px-2.5 py-1 text-xs font-semibold',
                                            'bg-emerald-100 text-emerald-800' => $category->is_active,
                                            'bg-gray-100 text-gray-700' => ! $category->is_active,
                                        ])>{{ $category->is_active ? 'Active' : 'Inactive' }}</span>
                                    </td>
                                @endif
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('categories.show', $category) }}" class="text-indigo-700 hover:underline">View</a>
                                    @if ($isAdmin)
                                        <a href="{{ route('categories.edit', $category) }}" class="ml-3 text-indigo-700 hover:underline">Edit</a>
                                        @if (! $category->products_count)
                                            @include('categories.delete')
                                        @endif
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin && ! $deleted ? 4 : 3 }}" class="py-8 text-center text-gray-500">No categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $categories->links() }}
    </div>
</x-app-layout>
