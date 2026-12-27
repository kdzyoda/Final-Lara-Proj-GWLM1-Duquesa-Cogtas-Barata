<div>
    <x-input-label for="unit_id" value="Measurement Unit" />
    <select id="unit_id" name="unit_id" class="mt-1 w-full rounded-md border-gray-300 shadow-sm" required>
        <option value="">Choose a unit</option>
        @foreach ($units as $unit)
            <option value="{{ $unit->id }}" @selected(old('unit_id', $product->unit_id ?? null) == $unit->id)>
                {{ $unit->name }} ({{ $unit->abbreviation }})
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('unit_id')" class="mt-1" />
    @if ($units->isEmpty())
        <p class="mt-2 text-sm text-gray-600">
            No measurement units are available.
            @if (auth()->user()->isAdmin())
                <a href="{{ route('measurement-units.create') }}" class="text-indigo-700 hover:underline">Add a unit</a>
            @endif
        </p>
    @elseif (isset($product))
        <p class="mt-2 text-sm text-gray-500">Changing the unit relabels existing stock and reorder levels without converting quantities or prices.</p>
    @endif
</div>
