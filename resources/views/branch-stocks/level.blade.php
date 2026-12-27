<div>
    <x-input-label for="reorder_level">Reorder Level{{ isset($unit) ? ' ('.$unit->abbreviation.')' : '' }}</x-input-label>
    <x-text-input id="reorder_level" name="reorder_level" type="number" min="0" step="0.01" max="99999999.99"
                  :value="old('reorder_level', $level)" class="mt-1 w-full" required aria-describedby="level-help" />
    <x-input-error :messages="$errors->get('reorder_level')" class="mt-1" />
    <p id="level-help" class="mt-2 text-sm text-gray-500">Low stock starts at or below this level. Zero units always shows as out of stock.</p>
</div>
