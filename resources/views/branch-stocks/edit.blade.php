<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit Reorder Level</h2>
    </x-slot>

    <div class="max-w-xl mx-auto px-4 py-6">
        <form method="POST" action="{{ route('branch-stocks.update', $stock) }}" class="bg-white rounded-lg shadow-sm p-6 space-y-5">
            @csrf
            @method('PUT')
            <div>
                <p class="text-sm text-gray-500">{{ $stock->branch->name }}</p>
                <h1 class="text-xl font-semibold text-gray-900 mt-1 break-words">{{ $stock->product->name }}</h1>
                <p class="text-sm text-gray-500">{{ $stock->product->sku }}</p>
            </div>
            <div class="flex items-center justify-between gap-2 rounded-md bg-gray-50 p-4 text-sm">
                <span>On hand <strong class="ml-2">{{ number_format($stock->quantity, 2) }} {{ $stock->product->unit->abbreviation }}</strong></span>
                <x-stock-status :stock="$stock" />
            </div>
            @include('branch-stocks.level', ['level' => $stock->reorder_level, 'unit' => $stock->product->unit])
            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('branch-stocks.index') }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
                <x-primary-button>Save Level</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
