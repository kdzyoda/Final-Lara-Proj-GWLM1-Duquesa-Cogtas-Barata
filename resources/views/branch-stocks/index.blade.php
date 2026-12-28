<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800">Branch Stock</h2>
                <p class="text-sm">Monitor stock levels in every branch.</p>
            </div>
            @if ($isAdmin)
                <a href="{{ route('branch-stocks.create', ['branch_id' => $branchId ?: null]) }}"
                   class="rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
                    + Add Product to Branch
                </a>
            @endif
        </div>
    </x-slot>

    <div class="store-page space-y-5">
        <form method="GET" action="{{ route('branch-stocks.index') }}" class="store-filters" role="search">
            <label for="search" class="sr-only">Search by product name, SKU or barcode</label>
            <x-text-input type="search" id="search" name="search" :value="$search"
                          placeholder="Product, SKU or barcode" class="w-full sm:max-w-xs" />
            @if ($isAdmin)
                <label for="branch_id" class="sr-only">Branch</label>
                <select id="branch_id" name="branch_id" class="w-full sm:w-auto rounded-md border-gray-300 shadow-sm">
                    <option value="">All branches</option>
                    @foreach ($branches as $branch)
                        <option value="{{ $branch->id }}" @selected($branchId === $branch->id)>{{ $branch->name }}</option>
                    @endforeach
                </select>
            @endif
            @if ($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <button type="submit" class="px-4 py-2 bg-gray-800 hover:bg-gray-700 text-white rounded-md">Apply</button>
            <a href="{{ route('branch-stocks.index') }}" class="px-4 py-2 border rounded-md bg-white">Clear</a>
        </form>

        <nav aria-label="Filter stock by status" class="stock-filters grid grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach (['' => 'All records'] + \App\Models\BranchStock::STATUSES as $key => $label)
                <a href="{{ route('branch-stocks.index', ['search' => $search !== '' ? $search : null, 'branch_id' => $branchId ?: null, 'status' => $key ?: null]) }}"
                   @if ($status === $key) aria-current="page" @endif
                   @class([
                       'bg-white rounded-lg px-4 py-3 border shadow-sm hover:border-indigo-400',
                       'border-indigo-500 ring-1 ring-indigo-500' => $status === $key,
                       'border-gray-200' => $status !== $key,
                   ])>
                    <span class="flex items-center gap-2 text-sm font-medium text-gray-600">
                        <span aria-hidden="true" @class([
                            'h-2 w-2 rounded-full',
                            'bg-indigo-500' => $key === '',
                            'bg-emerald-500' => $key === 'in',
                            'bg-amber-500' => $key === 'low',
                            'bg-red-500' => $key === 'out',
                        ])></span>{{ $label }}
                    </span>
                    <span class="block mt-1 text-2xl font-semibold text-gray-900">{{ $counts[$key] ?? array_sum($counts) }}</span>
                </a>
            @endforeach
        </nav>

        <div class="rounded-lg bg-white shadow-sm overflow-x-auto">
            <table class="store-table min-w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-700 whitespace-nowrap">
                    <tr>
                        <th scope="col" class="px-4 py-3">Product</th>
                        <th scope="col" class="px-4 py-3">Branch</th>
                        <th scope="col" class="px-4 py-3 text-right">On Hand</th>
                        <th scope="col" class="px-4 py-3 text-right">Reorder Level</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        @if ($isAdmin)
                            <th scope="col" class="px-4 py-3 text-right">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($stocks as $stock)
                        <tr>
                            <th data-label="Product" scope="row" class="px-4 py-3 font-medium">
                                <a href="{{ route('products.show', $stock->product) }}" class="text-indigo-700 hover:underline">{{ $stock->product->name }}</a>
                                <span class="block text-xs text-gray-500">{{ $stock->product->sku }}</span>
                            </th>
                            <td data-label="Branch" class="px-4 py-3">{{ $stock->branch->name }}</td>
                            <td data-label="On hand" class="px-4 py-3 text-right tabular-nums whitespace-nowrap">{{ number_format($stock->quantity, 2) }} {{ $stock->product->unit->abbreviation }}</td>
                            <td data-label="Reorder level" class="px-4 py-3 text-right tabular-nums whitespace-nowrap">{{ number_format($stock->reorder_level, 2) }} {{ $stock->product->unit->abbreviation }}</td>
                            <td data-label="Status" class="px-4 py-3"><x-stock-status :stock="$stock" /></td>
                            @if ($isAdmin)
                                <td data-label="Actions" class="row-actions px-4 py-3 text-right">
                                    <a href="{{ route('branch-stocks.edit', $stock) }}" class="edit-level whitespace-nowrap">Edit level</a>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin ? 6 : 5 }}" class="px-4 py-8 text-center text-gray-500">No matching stock records.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $stocks->links() }}
    </div>
</x-app-layout>
