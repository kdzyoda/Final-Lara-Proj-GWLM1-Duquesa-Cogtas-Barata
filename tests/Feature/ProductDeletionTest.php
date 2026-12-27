<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MeasurementUnit;
use App\Models\Organization;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductDeletionTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(): Product
    {
        return Product::create([
            'unit_id' => MeasurementUnit::where('abbreviation', 'pc')->firstOrFail()->id,
            'sku' => 'TEST-001',
            'barcode' => '123456789012',
            'name' => 'Test Coffee',
            'category_id' => Category::create(['name' => 'Coffee'])->id,
            'selling_price' => 100,
        ]);
    }

    public function test_only_an_admin_can_see_and_submit_the_delete_form(): void
    {
        $this->withoutVite();
        $product = $this->makeProduct();
        $url = route('products.destroy', $product);

        $this->delete($url)->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create(['role' => 'manager']));
        $this->get(route('products.index'))->assertOk()->assertDontSeeText('Delete');
        $this->delete($url)->assertForbidden();
        $this->assertModelExists($product);

        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->get(route('products.index'))->assertOk()
            ->assertSeeText('Delete Test Coffee (TEST-001)?')
            ->assertSeeText('Cancel')
            ->assertSee('action="'.$url.'"', false)
            ->assertSee('name="_method" value="DELETE"', false);

        $this->delete($url)->assertRedirect(route('products.index'))->assertSessionHas('success');
        $this->assertModelMissing($product);
    }

    public function test_branch_stock_prevents_deletion_even_without_sales(): void
    {
        $this->withoutVite();
        $product = $this->makeProduct();
        $branch = Organization::create(['org_type' => 'branch', 'code' => 'TEST', 'name' => 'Test Branch']);
        $stock = $product->branchStocks()->create(['branch_id' => $branch->id, 'quantity' => 5]);

        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->get(route('products.index'))->assertOk()
            ->assertSeeText('cannot be deleted')
            ->assertDontSeeText('Delete product');
        $this->delete(route('products.destroy', $product))->assertSessionHas('error');
        $this->assertModelExists($product);
        $this->assertModelExists($stock);
    }

    public function test_transaction_history_prevents_deletion_even_without_stock(): void
    {
        $this->seed();
        $product = $this->makeProduct();
        $item = $product->transactionItems()->create([
            'transaction_id' => Transaction::firstOrFail()->id,
            'quantity' => 1,
            'unit_price' => 100,
        ]);

        $this->actingAs(User::where('role', 'admin')->firstOrFail())
            ->delete(route('products.destroy', $product))->assertSessionHas('error');
        $this->assertModelExists($product);
        $this->assertModelExists($item);
    }
}
