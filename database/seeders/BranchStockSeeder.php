<?php

namespace Database\Seeders;

use App\Models\BranchStock;
use App\Models\Organization;
use App\Models\Product;
use Illuminate\Database\Seeder;

class BranchStockSeeder extends Seeder
{
    public function run(): void
    {
        $branches = Organization::where('org_type', 'branch')->get();
        $products = Product::all();

        foreach ($branches as $branchIndex => $branch) {
            foreach ($products as $productIndex => $product) {
                BranchStock::updateOrCreate(
                    [
                        'branch_id' => $branch->id,
                        'product_id' => $product->id,
                    ],
                    [
                        'quantity' => 30 + (($productIndex + $branchIndex) * 5),
                        'reorder_level' => 15,
                    ]
                );
            }
        }
    }
}
