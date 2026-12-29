<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\BranchStock;
use App\Models\Organization;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BranchStockController extends Controller
{
    private const LEVEL_RULES = ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'];

    public function index(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();
        $branches = $isAdmin ? Organization::where('org_type', 'branch')->orderBy('name')->get() : collect();
        $branchId = $isAdmin ? $request->integer('branch_id') : null;
        $search = $request->string('search')->trim()->value();
        $status = $request->string('status')->value();
        $status = array_key_exists($status, BranchStock::STATUSES) ? $status : '';

        $query = BranchStock::visibleTo($user)
            ->when($branchId, fn ($query) => $query->where('branch_id', $branchId))
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('product', function ($product) use ($search) {
                    $product->whereLike('name', "%{$search}%")
                        ->orWhereLike('sku', "%{$search}%")
                        ->orWhereLike('barcode', "%{$search}%");
                });
            });

        $counts = [];
        foreach (BranchStock::STATUSES as $key => $label) {
            $counts[$key] = (clone $query)->withStatus($key)->count();
        }

        $priority = ['out' => 0, 'low' => 1, 'in' => 2];
        $matches = $query->when($status, fn ($query) => $query->withStatus($status))
            ->get()
            ->sortBy(fn (BranchStock $stock) => [
                $priority[$stock->stockStatus()],
                $stock->branch_id,
                $stock->product_id,
            ]);

        $page = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 10;
        $stocks = (new LengthAwarePaginator(
            $matches->forPage($page, $perPage)->values()->load(['branch', 'product.unit']),
            $matches->count(),
            $perPage,
            $page,
            ['path' => $request->url()],
        ))->withQueryString();

        return view('branch-stocks.index', compact(
            'stocks', 'counts', 'branches', 'branchId', 'search', 'status', 'isAdmin'
        ));
    }

    public function create(Request $request)
    {
        $branches = Organization::where('org_type', 'branch')->where('is_active', true)->orderBy('name')->get();
        $branch = $branches->firstWhere('id', $request->integer('branch_id')) ?? $branches->first();
        $products = $branch
            ? Product::whereDoesntHave('branchStocks', fn ($query) => $query->where('branch_id', $branch->id))
                ->with('unit')->orderBy('name')->get(['id', 'name', 'sku', 'unit_id'])
            : collect();

        return view('branch-stocks.create', compact('branches', 'branch', 'products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'branch_id' => ['required', 'integer', Rule::exists('organizations', 'id')
                ->where('org_type', 'branch')->where('is_active', true)],
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'reorder_level' => self::LEVEL_RULES,
            'quantity' => ['missing'],
        ]);

        DB::transaction(function () use ($data, $request) {
            // The unique branch/product index also protects simultaneous submissions.
            $stock = BranchStock::firstOrCreate(
                ['branch_id' => $data['branch_id'], 'product_id' => $data['product_id']],
                ['quantity' => 0, 'reorder_level' => $data['reorder_level']]
            );
            if (! $stock->wasRecentlyCreated) {
                throw ValidationException::withMessages(['product_id' => 'This branch already tracks that product.']);
            }

            $this->recordChange($request->user(), $stock, 'initialized_branch_stock');
        }, 3);

        return redirect()->route('branch-stocks.index', ['branch_id' => $data['branch_id']])
            ->with('success', 'Product added to branch stock with zero on hand.');
    }

    public function edit(BranchStock $branchStock)
    {
        $stock = $branchStock->load(['product.unit', 'branch']);

        return view('branch-stocks.edit', compact('stock'));
    }

    public function update(Request $request, BranchStock $branchStock)
    {
        $data = $request->validate([
            'reorder_level' => self::LEVEL_RULES,
            'quantity' => ['missing'],
            'product_id' => ['missing'],
            'branch_id' => ['missing'],
        ]);

        DB::transaction(function () use ($branchStock, $data, $request) {
            $stock = BranchStock::lockForUpdate()->findOrFail($branchStock->id);
            $previous = $stock->reorder_level;
            $stock->reorder_level = $data['reorder_level'];
            if ($stock->isDirty('reorder_level')) {
                $stock->save();
                $this->recordChange($request->user(), $stock, 'updated_reorder_level', $previous);
            }
        }, 3);

        return redirect()->route('branch-stocks.index', ['branch_id' => $branchStock->branch_id, 'search' => $branchStock->product->sku])
            ->with('success', 'Reorder level saved.');
    }

    private function recordChange(User $user, BranchStock $stock, string $action, ?string $previous = null): void
    {
        AuditLog::create([
            'user_id' => $user->id,
            'branch_id' => $stock->branch_id,
            'action' => $action,
            'entity_type' => 'BranchStock',
            'entity_id' => $stock->id,
            'old_values' => $previous === null ? null : ['reorder_level' => $previous],
            'new_values' => $stock->only('product_id', 'reorder_level', 'quantity'),
            'request_id' => (string) Str::uuid(),
            'outcome' => 'success',
        ]);
    }
}
