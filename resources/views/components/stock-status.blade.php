@props(['stock'])
@php($status = $stock->stockStatus())
<span @class([
    'record-status inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold',
    'bg-red-100 text-red-800' => $status === 'out',
    'bg-amber-100 text-amber-800' => $status === 'low',
    'bg-emerald-100 text-emerald-800' => $status === 'in',
])>{{ \App\Models\BranchStock::STATUSES[$status] }}</span>
