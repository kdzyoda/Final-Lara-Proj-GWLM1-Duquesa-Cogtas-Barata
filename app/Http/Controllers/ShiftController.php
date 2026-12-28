<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShiftController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $shifts = Shift::with(['branch', 'user'])
            ->withCount('transactions')
            ->when(! $user->isAdmin(), fn ($query) => $query->where('branch_id', $user->branch_id))
            ->latest()
            ->paginate(10);

        return view('shifts.index', compact('shifts'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if (Shift::where('branch_id', $user->branch_id)->where('status', 'open')->exists()) {
            return back()->with('error', 'Your branch already has an open shift.');
        }

        Shift::create([
            'branch_id' => $user->branch_id,
            'user_id' => $user->id,
            'shift_number' => 'SHF-' . now()->format('Ymd') . '-' . Str::upper(Str::random(4)),
            'status' => 'open',
        ]);

        return back()->with('success', 'Shift opened.');
    }

    public function close(Request $request, Shift $shift)
    {
        $user = $request->user();

        abort_unless($user->isAdmin() || $shift->branch_id === $user->branch_id, 403);

        $shift->update(['status' => 'closed']);

        return back()->with('success', 'Shift closed.');
    }

    public function show(Request $request, Shift $shift)
    {
    $user = $request->user();

    abort_unless($user->isAdmin() || $shift->branch_id === $user->branch_id, 403);

    $shift->load(['branch', 'user', 'transactions.items']);

    $totalSales = $shift->transactions
        ->where('transaction_type', 'sale')
        ->where('status', 'posted')
        ->flatMap->items
        ->sum(fn ($item) => $item->quantity * $item->unit_price);

    return view('shifts.show', compact('shift', 'totalSales'));
    }

    public function edit(Shift $shift)
    {
    return view('shifts.edit', compact('shift'));
    }

    public function update(Request $request, Shift $shift)
    {
        if ($shift->status === 'closed' && $shift->reviewed_by) {
            return back()->with('error', 'Reviewed shifts cannot be changed.');
        }

    $data = $request->validate([
        'status' => ['required', 'in:open,closed'],
    ]);

    $anotherOpen = Shift::where('branch_id', $shift->branch_id)
        ->where('status', 'open')
        ->whereKeyNot($shift->id)
        ->exists();

    if ($data['status'] === 'open' && $anotherOpen) {
        return back()->with('error', 'This branch already has an open shift.');
    }

    $shift->update([
        'status' => $data['status'],
        'reviewed_by' => $request->boolean('reviewed') ? $request->user()->id : null,
    ]);

    return redirect()->route('shifts.show', $shift)->with('success', 'Shift updated.');
    }

    public function destroy(Shift $shift)
    {
        if ($shift->status === 'closed' && $shift->reviewed_by) {
            return back()->with('error', 'Reviewed shifts cannot be changed.');
        }

    // Deleting would also remove its transactions, so block it
    if ($shift->transactions()->exists()) {
        return back()->with('error', 'Cannot delete a shift that has transactions.');
    }

    $shift->delete();

    return redirect()->route('shifts.index')->with('success', 'Shift deleted.');
}

}
