<x-app-layout>
    <x-slot name="header">
        <div class="category-heading">
            <h2>{{ $deleted ? 'Deleted Categories' : 'Categories' }}</h2>
            @if ($isAdmin && ! $deleted)
                <a href="{{ route('categories.create') }}" class="category-add">+ Add Category</a>
            @endif
        </div>
    </x-slot>

    <div class="category-catalog">
        <div class="category-toolbar">
            <form method="GET" action="{{ route('categories.index') }}" role="search">
                @if ($deleted)
                    <input type="hidden" name="deleted" value="1">
                @endif
                <label class="category-search">
                    <span class="sr-only">Search categories by name</span>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                        <circle cx="10" cy="10" r="7"/>
                        <path stroke-linecap="round" d="m15 15 6 6"/>
                    </svg>
                    <x-text-input id="search" type="search" name="search" :value="$search" placeholder="Search by category name..." />
                </label>
                <button type="submit">Search</button>
                <a href="{{ route('categories.index', $deleted ? ['deleted' => 1] : []) }}">Clear</a>
            </form>
            @if ($isAdmin)
                <a class="category-archive" href="{{ route('categories.index', $deleted ? [] : ['deleted' => 1]) }}">
                    @if ($deleted)
                        <span aria-hidden="true">&larr;</span> Back to Categories
                    @else
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M8 4V2h8v2h5v3H3V4zm-3 5h14v11a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2Z"/>
                        </svg>
                        Deleted Categories
                    @endif
                </a>
            @endif
        </div>

        <div class="category-table">
            <table aria-label="{{ $deleted ? 'Deleted categories' : 'Categories' }}">
                <thead>
                    <tr>
                        <th scope="col" class="category-number"><span aria-hidden="true">#</span><span class="sr-only">Row number</span></th>
                        <th scope="col">Category Name</th>
                        @unless ($deleted)
                            <th scope="col" class="category-products">Products</th>
                        @endunless
                        @if ($isAdmin)
                            <th scope="col" class="category-status">{{ $deleted ? 'Deleted on' : 'Status' }}</th>
                        @endif
                        <th scope="col" class="category-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="category-number">{{ $categories->firstItem() + $loop->index }}</td>
                            <th scope="row" class="category-name">
                                <span data-category="{{ $category->name }}">{{ $category->name }}</span>
                                @if ($category->description)
                                    <span class="block mt-1 text-sm font-normal text-gray-500">{{ $category->description }}</span>
                                @endif
                            </th>
                            @if ($deleted)
                                <td class="category-status">{{ $category->deleted_at->format('M j, Y') }}</td>
                                <td class="category-actions">
                                    <form method="POST" action="{{ route('categories.restore', $category) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit">Restore</button>
                                    </form>
                                </td>
                            @else
                                <td class="category-products">
                                    <span>{{ $category->products_count }}</span>
                                    <span class="catalog-count-label">{{ $category->products_count == 1 ? 'Product' : 'Products' }}</span>
                                </td>
                                @if ($isAdmin)
                                    <td class="category-status">
                                        <span class="{{ $category->is_active ? 'is-active' : 'is-inactive' }}">
                                            {{ $category->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                @endif
                                <td class="category-actions">
                                    <div>
                                        <a href="{{ route('categories.show', $category) }}" aria-label="View {{ $category->name }}">View</a>
                                        @if ($isAdmin)
                                            <a href="{{ route('categories.edit', $category) }}" aria-label="Edit {{ $category->name }}">Edit</a>
                                            @if (! $category->products_count)
                                                @include('categories.delete')
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin && ! $deleted ? 5 : 4 }}" class="py-8 text-center text-gray-500">No categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $categories->links() }}
    </div>

    @push('scripts')
        <link rel="stylesheet" href="https://fonts.bunny.net/css?family=figtree:700,800&display=swap">
    @endpush
</x-app-layout>
