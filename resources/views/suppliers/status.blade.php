<span @class([
    'record-status inline-flex rounded-full px-2.5 py-1 text-xs font-semibold',
    'bg-emerald-100 text-emerald-800' => $supplier->is_active,
    'bg-gray-100 text-gray-700' => ! $supplier->is_active,
])>
    {{ $supplier->is_active ? 'Active' : 'Inactive' }}
</span>
