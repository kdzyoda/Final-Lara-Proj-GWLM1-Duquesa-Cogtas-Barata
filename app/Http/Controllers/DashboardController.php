<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\BranchStock;
use App\Models\Organization;
use App\Models\Product;
use App\Models\Shift;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user()->load('branch');
        $stockQuery = BranchStock::visibleTo($user);

        $stats = [
            'organizations' => Organization::count(),
            'products' => Product::count(),
            'branch_stocks' => $stockQuery->count(),
            'shifts' => Shift::count(),
            'transactions' => Transaction::count(),
            'audit_logs' => AuditLog::count(),
        ];

        $branches = Organization::whereIn('id', (clone $stockQuery)->select('branch_id'))
            ->orderBy('name')->get(['id', 'name', 'code']);
        $branch = $branches->find($request->integer('branch_id'));
        $branchCode = $branch?->code ?? ($branches->count() === 1 ? $branches->first()->code : 'All Branches');

        $chartStocks = fn ($query) => $query->visibleTo($user)
            ->when($branch, fn ($query) => $query->where('branch_id', $branch->id));
        $stockTotals = Product::query()->select('id as product_id')
            ->whereHas('branchStocks', $chartStocks)
            ->withSum(['branchStocks as quantity' => $chartStocks], 'quantity')
            ->withSum(['branchStocks as reorder_level' => $chartStocks], 'reorder_level');

        // Keep the BranchStock decimal casts and product relation on each paginated total.
        $branchStocks = BranchStock::query()->fromSub($stockTotals, 'stock_totals')
            ->orderBy('product_id')
            ->with('product.unit')
            ->simplePaginate(5, ['*'], 'stock_page')
            ->withQueryString();

        $showAllShifts = $request->boolean('all_shifts');
        $shifts = Shift::with(['branch', 'user', 'reviewer'])->latest()->latest('id');
        $recentShifts = $showAllShifts
            ? $shifts->paginate(25, ['*'], 'shift_page')->withQueryString()->fragment('shifts')
            : $shifts->limit(5)->get();

        $recentTransactions = Transaction::with(['shift', 'supplier', 'postedBy'])
            ->withCount('items')
            ->latest()
            ->latest('id')
            ->limit(5)
            ->get();

        $stockChart = [
            'labels' => $branchStocks->map(fn (BranchStock $stock) => $stock->product->name.' ('.$branchCode.') · '.$stock->product->unit->abbreviation)->values(),
            'names' => $branchStocks->map(fn (BranchStock $stock) => $stock->product->name)->values(),
            'quantities' => $branchStocks->pluck('quantity')->values(),
            'reorderLevels' => $branchStocks->pluck('reorder_level')->values(),
        ];

        $periods = ['month' => 'This Month', 'week' => 'This Week', 'year' => 'This Year', 'all' => 'All Time'];
        $period = $request->query('period', 'month');
        if (! in_array($period, array_keys($periods), true)) {
            $period = 'month';
        }
        $start = match ($period) {
            'week' => now()->startOfWeek(),
            'year' => now()->startOfYear(),
            'all' => null,
            default => now()->startOfMonth(),
        };
        $typeCounts = Transaction::query()
            ->when($start, fn ($query) => $query->whereBetween('created_at', [$start, now()]))
            ->select('transaction_type')
            ->cursor()
            ->countBy('transaction_type')
            ->collect()
            ->sortKeys() // The stable count sort keeps tied types alphabetical.
            ->sortDesc();

        $transactionChart = [
            'labels' => $typeCounts->keys()->map(fn (string $type) => ucwords(str_replace('_', ' ', $type)))->values(),
            'counts' => $typeCounts->values(),
            'total' => $typeCounts->sum(),
            'colors' => $typeCounts->keys()->map(fn ($type) => match ($type) {
                'sale' => '#863300',
                'stock_in' => '#ff8000',
                'adjustment' => '#ffb200',
                default => '#437ea6',
            }),
        ];

        return view('dashboard', compact(
            'user',
            'stats',
            'branchStocks',
            'branches',
            'branch',
            'periods',
            'period',
            'showAllShifts',
            'recentShifts',
            'recentTransactions',
            'stockChart',
            'transactionChart'
        ));
    }
}
