<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Transaction;
use App\Models\TransactionNote;

class TransactionNoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    foreach (Transaction::take(10)->get() as $transaction) {
        TransactionNote::create([
            'transaction_id' => $transaction->id,
            'user_id' => $transaction->posted_by,
            'note' => 'Sample note for ' . $transaction->transaction_number,
        ]);
    }
}
}
