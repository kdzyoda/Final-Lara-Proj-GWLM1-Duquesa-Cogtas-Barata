<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\TransactionNote;
class TransactionNoteController extends Controller
{
    public function store(Request $request, Transaction $transaction)
    {
    abort_unless(
        $request->user()->isAdmin() || $transaction->shift?->branch_id === $request->user()->branch_id,
        403
    );

    $data = $request->validate(['note' => ['required', 'string', 'max:255']]);

    $transaction->notes()->create($data + ['user_id' => $request->user()->id]);

    return back()->with('success', 'Note added.');
    }

    public function destroy(TransactionNote $note)
    {
    $note->delete();

    return back()->with('success', 'Note deleted.');
    }
}
