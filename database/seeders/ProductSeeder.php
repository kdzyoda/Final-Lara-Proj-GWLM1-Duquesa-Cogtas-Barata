<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MeasurementUnit;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['sku' => 'COF-001', 'barcode' => '480000100001', 'name' => 'Paddler Espresso', 'category_name' => 'Hot Coffee', 'selling_price' => 110.00],
            ['sku' => 'COF-002', 'barcode' => '480000100002', 'name' => 'Iced Spanish Latte', 'category_name' => 'Iced Coffee', 'selling_price' => 145.00],
            ['sku' => 'COF-003', 'barcode' => '480000100003', 'name' => 'Caramel Macchiato', 'category_name' => 'Iced Coffee', 'selling_price' => 155.00],
            ['sku' => 'COF-004', 'barcode' => '480000100004', 'name' => 'Matcha Cream Latte', 'category_name' => 'Non-Coffee', 'selling_price' => 150.00],
            ['sku' => 'COF-005', 'barcode' => '480000100005', 'name' => 'Americano', 'category_name' => 'Hot Coffee', 'selling_price' => 105.00],
            ['sku' => 'COF-006', 'barcode' => '480000100006', 'name' => 'Sea Salt Latte', 'category_name' => 'Iced Coffee', 'selling_price' => 160.00],
            ['sku' => 'COF-007', 'barcode' => '480000100007', 'name' => 'Dark Mocha Frappe', 'category_name' => 'Blended', 'selling_price' => 165.00],
            ['sku' => 'PAS-001', 'barcode' => '480000200001', 'name' => 'Butter Croissant', 'category_name' => 'Pastries', 'selling_price' => 95.00],
            ['sku' => 'PAS-002', 'barcode' => '480000200002', 'name' => 'Chocolate Chip Cookie', 'category_name' => 'Pastries', 'selling_price' => 75.00],
            ['sku' => 'PAS-003', 'barcode' => '480000200003', 'name' => 'Cinnamon Roll', 'category_name' => 'Pastries', 'selling_price' => 90.00],
        ];

        $piece = MeasurementUnit::firstOrCreate(['abbreviation' => 'pc'], ['name' => 'Piece']);
        foreach ($products as $product) {
            $category = Category::firstOrCreate(['name' => $product['category_name']]);
            $product['category_id'] = $category->id;
            unset($product['category_name']);
            $record = Product::firstOrNew(['sku' => $product['sku']]);
            $record->unit_id ??= $piece->id;
            $record->fill($product)->save();
        }
    }
}
