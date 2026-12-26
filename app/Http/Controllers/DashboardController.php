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

        $branchStocks = $stockQuery->with(['branch', 'product.unit'])
            ->orderBy('branch_id')
            ->limit(10)
            ->get();

        $recentShifts = Shift::with(['branch', 'user', 'reviewer'])
            ->latest()
            ->limit(5)
            ->get();

        $recentTransactions = Transaction::with(['shift.branch', 'supplier', 'postedBy', 'items.product'])
            ->latest()
            ->limit(5)
            ->get();

        $stockChart = [
            'labels' => $branchStocks->map(fn (BranchStock $stock) => $stock->product->name.' ('.$stock->branch->code.') · '.$stock->product->unit->abbreviation)->values(),
            'quantities' => $branchStocks->pluck('quantity')->values(),
            'reorderLevels' => $branchStocks->pluck('reorder_level')->values(),
        ];

        $typeCounts = Transaction::all()
            ->groupBy('transaction_type')
            ->map->count();

        $transactionChart = [
            'labels' => $typeCounts->keys()->map(fn (string $type) => ucwords(str_replace('_', ' ', $type)))->values(),
            'counts' => $typeCounts->values(),
        ];

        return view('dashboard', compact(
            'user',
            'stats',
            'branchStocks',
            'recentShifts',
            'recentTransactions',
            'stockChart',
            'transactionChart'
        ));
    }
}
