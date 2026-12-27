<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MeasurementUnit;
use App\Models\Organization;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductDetailsTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->product = Product::create([
            'unit_id' => MeasurementUnit::where('abbreviation', 'pc')->firstOrFail()->id,
            'sku' => 'TEA-101',
            'barcode' => '012345678901',
            'name' => 'Ginger Tea',
            'category_id' => Category::create(['name' => 'Hot Drinks'])->id,
            'selling_price' => 89.5,
        ]);
    }

    private function stockAt(string $code, float $quantity): Organization
    {
        $branch = Organization::create(['org_type' => 'branch', 'code' => $code, 'name' => $code.' Branch']);
        $this->product->branchStocks()->create([
            'branch_id' => $branch->id,
            'quantity' => $quantity,
            'reorder_level' => 5,
        ]);

        return $branch;
    }

    public function test_admin_can_view_product_and_stock_status_at_each_branch(): void
    {
        $this->stockAt('North', 10.25);
        $this->stockAt('South', 5);
        $this->stockAt('East', 0);

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('products.show', $this->product))
            ->assertOk()
            ->assertSeeText(['Ginger Tea', 'Hot Drinks', 'TEA-101', '012345678901', '₱89.50'])
            ->assertSeeTextInOrder([
                'North Branch', '10.25', '5.00', 'In stock',
                'South Branch', '5.00', 'Low stock',
                'East Branch', '0.00', 'Out of stock',
            ]);
    }

    public function test_staff_only_see_their_own_branch_even_if_they_request_another(): void
    {
        $own = $this->stockAt('North', 12);
        $other = $this->stockAt('South', 3);
        $staff = User::factory()->create(['role' => 'manager', 'branch_id' => $own->id]);

        $this->actingAs($staff)
            ->get(route('products.show', ['product' => $this->product, 'branch_id' => $other->id]))
            ->assertOk()
            ->assertSeeText('North Branch')
            ->assertDontSeeText('South Branch')
            ->assertDontSeeText('Low stock');
    }

    public function test_list_and_details_keep_the_search_and_page_when_stock_is_missing(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $filters = ['search' => 'Ginger Tea', 'page' => 1];
        $list = route('products.index', $filters);
        $details = route('products.show', ['product' => $this->product] + $filters);

        $this->get($list)->assertOk()->assertSee($details);
        $this->get($details)->assertOk()
            ->assertSee($list)
            ->assertSeeText('No stock records are available for this product.')
            ->assertDontSeeText('Out of stock');
    }

    public function test_details_require_login_and_an_existing_product(): void
    {
        $this->get(route('products.show', $this->product))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())
            ->get(route('products.show', 9999))->assertNotFound();
    }
}
