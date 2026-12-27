<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Supplier Details</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-6 space-y-5">
        <a href="{{ route('suppliers.index') }}" class="text-sm font-medium text-indigo-700 hover:underline">
            &larr; Back to Suppliers
        </a>
        <section class="bg-white rounded-lg shadow-sm p-6 space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="min-w-0">
                    <div class="flex items-center gap-3 text-sm text-gray-600">
                        {{ $supplier->code }}
                        @include('suppliers.status')
                    </div>
                    <h1 class="mt-2 text-2xl font-semibold text-gray-900 break-words">{{ $supplier->name }}</h1>
                </div>
                <a href="{{ route('suppliers.edit', $supplier) }}" class="rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
                    Edit Supplier
                </a>
            </div>

            <dl class="grid sm:grid-cols-2 gap-5 border-t pt-5 text-sm">
                @foreach (['contact_person' => 'Contact Person', 'phone' => 'Phone', 'email' => 'Email', 'address' => 'Address'] as $field => $label)
                    <div class="min-w-0">
                        <dt class="text-gray-500">{{ $label }}</dt>
                        <dd class="mt-1 font-medium text-gray-900 break-words">{{ $supplier->$field ?? '—' }}</dd>
                    </div>
                @endforeach
            </dl>
            <div class="border-t pt-5 text-sm text-gray-600">
                @if ($supplier->supplied_transactions_count)
                    <p>This supplier has {{ $supplier->supplied_transactions_count }} linked {{ Str::plural('transaction', $supplier->supplied_transactions_count) }} and cannot be deleted.</p>
                    @if ($supplier->is_active)
                        <p class="mt-1">To hide it from staff, choose Edit Supplier and change the status to Inactive.</p>
                    @endif
                @else
                    <p>No linked transactions.</p>
                @endif
            </div>
        </section>
    </div>
</x-app-layout>
