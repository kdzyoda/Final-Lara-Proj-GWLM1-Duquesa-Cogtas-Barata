<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Organization;
use App\Models\Product;
use App\Models\Shift;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class OperationsSeeder extends Seeder
{
    public function run(): void
    {
        $mainBranch = Organization::where('code', 'BR-MAIN')->firstOrFail();
        $ampBranch = Organization::where('code', 'BR-AMP')->firstOrFail();
        $supplier = Organization::where('code', 'SUP-ROAST')->firstOrFail();

        $admin = User::where('email', 'admin@paddlerscoffee.test')->firstOrFail();
        $manager = User::where('email', 'manager@paddlerscoffee.test')->firstOrFail();
        $cashier = User::where('email', 'cashier@paddlerscoffee.test')->firstOrFail();

        $shiftMain = Shift::updateOrCreate(
            ['shift_number' => 'SHF-20261224-001'],
            [
                'branch_id' => $mainBranch->id,
                'user_id' => $manager->id,
                'reviewed_by' => $admin->id,
                'status' => 'closed',
            ]
        );

        $shiftAmp = Shift::updateOrCreate(
            ['shift_number' => 'SHF-20261224-002'],
            [
                'branch_id' => $ampBranch->id,
                'user_id' => $cashier->id,
                'reviewed_by' => null,
                'status' => 'open',
            ]
        );

        $products = Product::orderBy('id')->get();

        $transactions = [
            ['number' => 'TXN-20261224-0001', 'shift' => $shiftMain, 'supplier_id' => null, 'posted_by' => $manager->id, 'type' => 'sale', 'status' => 'posted', 'p_idx' => [0, 1]],
            ['number' => 'TXN-20261224-0002', 'shift' => $shiftAmp, 'supplier_id' => $supplier->id, 'posted_by' => $cashier->id, 'type' => 'stock_in', 'status' => 'posted', 'p_idx' => [2]],
            ['number' => 'TXN-20261224-0003', 'shift' => $shiftMain, 'supplier_id' => null, 'posted_by' => $manager->id, 'type' => 'sale', 'status' => 'posted', 'p_idx' => [3, 7]],
            ['number' => 'TXN-20261224-0004', 'shift' => $shiftAmp, 'supplier_id' => null, 'posted_by' => $cashier->id, 'type' => 'sale', 'status' => 'posted', 'p_idx' => [4]],
            ['number' => 'TXN-20261224-0005', 'shift' => $shiftMain, 'supplier_id' => null, 'posted_by' => $manager->id, 'type' => 'adjustment', 'status' => 'posted', 'p_idx' => [5]],
            ['number' => 'TXN-20261224-0006', 'shift' => $shiftAmp, 'supplier_id' => null, 'posted_by' => $cashier->id, 'type' => 'sale', 'status' => 'posted', 'p_idx' => [6, 8]],
            ['number' => 'TXN-20261224-0007', 'shift' => $shiftMain, 'supplier_id' => $supplier->id, 'posted_by' => $admin->id, 'type' => 'stock_in', 'status' => 'posted', 'p_idx' => [0]],
            ['number' => 'TXN-20261224-0008', 'shift' => $shiftAmp, 'supplier_id' => null, 'posted_by' => $cashier->id, 'type' => 'sale', 'status' => 'posted', 'p_idx' => [1, 9]],
            ['number' => 'TXN-20261224-0009', 'shift' => $shiftMain, 'supplier_id' => null, 'posted_by' => $manager->id, 'type' => 'sale', 'status' => 'posted', 'p_idx' => [2]],
            ['number' => 'TXN-20261224-0010', 'shift' => $shiftAmp, 'supplier_id' => null, 'posted_by' => $cashier->id, 'type' => 'sale', 'status' => 'posted', 'p_idx' => [3]],
        ];

        foreach ($transactions as $data) {
            $txn = Transaction::updateOrCreate(
                ['transaction_number' => $data['number']],
                [
                    'shift_id' => $data['shift']->id,
                    'supplier_id' => $data['supplier_id'],
                    'posted_by' => $data['posted_by'],
                    'voided_by' => null,
                    'transaction_type' => $data['type'],
                    'status' => $data['status'],
                ]
            );

            foreach ($data['p_idx'] as $idx) {
                $product = $products[$idx] ?? $products->first();
                TransactionItem::updateOrCreate(
                    [
                        'transaction_id' => $txn->id,
                        'product_id' => $product->id,
                    ],
                    [
                        'quantity' => 2,
                        'unit_price' => $product->selling_price,
                    ]
                );
            }
        }

        AuditLog::updateOrCreate(
            ['user_id' => $admin->id, 'branch_id' => $mainBranch->id, 'action' => 'reviewed_shift', 'entity_type' => 'Shift'],
            []
        );

        AuditLog::updateOrCreate(
            ['user_id' => $cashier->id, 'branch_id' => $ampBranch->id, 'action' => 'posted_stock_in', 'entity_type' => 'Transaction'],
            []
        );
    }
}
