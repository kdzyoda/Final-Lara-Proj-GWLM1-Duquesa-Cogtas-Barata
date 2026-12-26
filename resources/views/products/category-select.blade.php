<div>
    <x-input-label for="category_id" value="Category" />
    <select id="category_id" name="category_id" class="mt-1 w-full rounded-md border-gray-300 shadow-sm" required>
        <option value="">Choose a category</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id ?? null) == $category->id)>
                {{ $category->name }}{{ $category->is_active ? '' : ' (inactive)' }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('category_id')" class="mt-1" />
    @if ($categories->isEmpty())
        <p class="mt-2 text-sm text-gray-600">
            No active categories are available.
            @if (auth()->user()->isAdmin())
                <a href="{{ route('categories.create') }}" class="text-indigo-700 hover:underline">Add a category</a>
            @endif
        </p>
    @endif
</div>
