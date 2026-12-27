<?php

namespace App\Http\Controllers;

use App\Models\Transaction;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['shift.branch', 'items', 'postedBy'])
            ->latest()
            ->paginate(10);

        return view('transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
   {
    $transaction->load(['shift.branch', 'items.product', 'postedBy']);

    return view('transactions.show', compact('transaction'));
   }
}
