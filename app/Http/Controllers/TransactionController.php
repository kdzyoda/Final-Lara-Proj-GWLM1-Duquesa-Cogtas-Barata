<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\Shift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\BranchStock;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
    $user = $request->user();

    $transactions = Transaction::with(['shift.branch', 'items', 'postedBy'])
        ->when(! $user->isAdmin(), fn ($query) =>
            $query->whereHas('shift', fn ($shift) => $shift->where('branch_id', $user->branch_id)))
        ->when($request->filled('search'), fn ($query) =>
            $query->where('transaction_number', 'like', '%' . $request->search . '%'))
        ->when($request->filled('type'), fn ($query) =>
            $query->where('transaction_type', $request->type))
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('transactions.index', compact('transactions'));
    }

    public function show(Request $request, Transaction $transaction)
   {
    $transaction->load(['shift.branch', 'items.product', 'postedBy']);

    abort_unless(
        $request->user()->isAdmin() || $transaction->shift?->branch_id === $request->user()->branch_id,
        403
    );

    return view('transactions.show', compact('transaction'));
   }

   public function create()
   {
    $shifts = $this->openShifts()->with('branch')->get();
    $products = Product::orderBy('name')->get();
    $transaction = new Transaction;

    return view('transactions.create', compact('transaction', 'shifts', 'products'));
   }

   public function store(Request $request)
   {
    $data = $request->validate([
        'transaction_type' => ['required', Rule::in(['sale', 'stock_in', 'adjustment'])],
        'shift_id' => ['required', Rule::in($this->openShifts()->pluck('id'))],
        'items' => ['required', 'array', 'min:1'],
        'items.*.product_id' => ['required', 'distinct', 'exists:products,id'],
        'items.*.quantity' => ['required', 'numeric', 'gt:0', 'max:10000'],
    ], $this->errorMessages());

    $transaction = DB::transaction(function () use ($data, $request) {
        $transaction = Transaction::create([
            'shift_id' => $data['shift_id'],
            'posted_by' => $request->user()->id,
            'transaction_type' => $data['transaction_type'],
            'transaction_number' => 'TXN-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
            'status' => 'posted',
        ]);

        foreach ($data['items'] as $item) {
            $transaction->items()->create([
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => Product::findOrFail($item['product_id'])->selling_price,
            ]);
        }

        $this->applyStock($transaction);
        $this->checkStock();
        $this->audit($transaction, 'create');
        return $transaction;
    });

    return redirect()->route('transactions.show', $transaction)
        ->with('success', 'Transaction created successfully.');
}

    // Open shifts only; non-admins see only their own branch
    private function openShifts()
    {
    $user = request()->user();

    return Shift::where('status', 'open')
        ->when(! $user->isAdmin(), fn ($query) => $query->where('branch_id', $user->branch_id));
    }

    public function edit(Transaction $transaction)
{
    abort_unless($this->canModify($transaction), 403);

    $shifts = $this->openShifts()->with('branch')->get();
    $products = Product::orderBy('name')->get();

    return view('transactions.create', compact('transaction', 'shifts', 'products'));
}

    public function update(Request $request, Transaction $transaction)
{
    abort_unless($this->canModify($transaction), 403);

    $data = $request->validate([
        'transaction_type' => ['required', Rule::in(['sale', 'stock_in', 'adjustment'])],
        'shift_id' => ['required', Rule::in($this->openShifts()->pluck('id'))],
        'items' => ['required', 'array', 'min:1'],
        'items.*.product_id' => ['required', 'distinct', 'exists:products,id'],
        'items.*.quantity' => ['required', 'numeric', 'gt:0', 'max:10000'],
    ], $this->errorMessages());

    DB::transaction(function () use ($data, $transaction) {
        abort_unless(Transaction::lockForUpdate()->findOrFail($transaction->id)->status === 'posted', 403);
        $this->applyStock($transaction, true); // Reverse stock for old items
        $oldPrices = $transaction->items()->pluck('unit_price', 'product_id');

        $transaction->update([
            'shift_id' => $data['shift_id'],
            'transaction_type' => $data['transaction_type'],
        ]);

        $transaction->items()->delete();

        foreach ($data['items'] as $item) {
            $transaction->items()->create([
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $oldPrices[$item['product_id']]
                    ?? Product::findOrFail($item['product_id'])->selling_price,
            ]);
        }
        $this->applyStock($transaction);
        $this->checkStock();
        $this->audit($transaction, 'update');
    });

    return redirect()->route('transactions.show', $transaction)
        ->with('success', 'Transaction updated successfully.');
}

    private function canModify(Transaction $transaction): bool
    {
    return $transaction->status === 'posted'
        && $this->openShifts()->whereKey($transaction->shift_id)->exists();
    }

    public function void(Transaction $transaction)
    {
        abort_unless($this->canModify($transaction), 403);

        DB::transaction(function () use ($transaction) {
            $locked = Transaction::lockForUpdate()->findOrFail($transaction->id);
            abort_unless($locked->status === 'posted', 403);

            $this->applyStock($locked, true);
            $this->checkStock();
            $locked->update(['status' => 'voided', 'voided_by' => request()->user()->id]);
            $this->audit($locked, 'void');
        });

        return back()->with('success', 'Transaction voided.');
    }

    public function destroy(Transaction $transaction)
    {
        // Only voided records can be deleted; their stock is already reversed
        abort_unless($transaction->status === 'voided', 403);

        DB::transaction(function () use ($transaction) {
            $this->audit($transaction, 'delete');
            $transaction->delete();
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction deleted successfully.');
    }

    private function audit(Transaction $transaction, string $action): void
    {
        AuditLog::create([
            'user_id' => request()->user()->id,
            'branch_id' => $transaction->shift()->value('branch_id'),
            'action' => $action,
            'entity_type' => 'Transaction',
            'entity_id' => $transaction->id,
            'new_values' => $transaction->only('transaction_number', 'transaction_type', 'status'),
            'request_id' => (string) Str::uuid(),
            'outcome' => 'success',
        ]);
    }

    private function applyStock(Transaction $transaction, bool $reverse = false): void
    {
    $branchId = $transaction->shift()->value('branch_id');
    $sign = $transaction->transaction_type === 'stock_in' ? 1 : -1;
    $sign = $reverse ? -$sign : $sign;

    foreach ($transaction->items()->orderBy('product_id')->get() as $item) {
        $stock = BranchStock::firstOrCreate(
            ['branch_id' => $branchId, 'product_id' => $item->product_id],
            ['quantity' => 0]
        );

        // Lock the row so two sales can't change it at the same time
        BranchStock::lockForUpdate()->find($stock->id)->increment('quantity', $sign * $item->quantity);
    }
    }

    private function checkStock(): void
    {
    $short = BranchStock::with('product')->where('quantity', '<', 0)->first();

    if ($short) {
        throw ValidationException::withMessages([
            'stock' => "Not enough stock for {$short->product->name}.",
        ]);
    }
    }

    private function errorMessages(): array
    {
        return [
            'shift_id.required' => 'Please select a shift.',
            'items.*.product_id.required' => 'Please select a product.',
            'items.*.product_id.distinct' => 'Each product can only be added once.',
            'items.*.quantity.required' => 'Please enter a quantity.',
            'items.*.quantity.gt' => 'Quantity must be more than 0.',
        ];
    }
}
