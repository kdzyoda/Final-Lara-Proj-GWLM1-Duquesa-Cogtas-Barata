<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\BranchStock;
use App\Models\Category;
use App\Models\MeasurementUnit;
use App\Models\Organization;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BranchStockManagementTest extends TestCase
{
    use RefreshDatabase;

    private Organization $north;
    private Organization $south;
    private Product $tea;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->north = Organization::create(['org_type' => 'branch', 'code' => 'N', 'name' => 'North']);
        $this->south = Organization::create(['org_type' => 'branch', 'code' => 'S', 'name' => 'South']);
        $this->tea = $this->product(1);
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    private function product(int $id): Product
    {
        return Product::create([
            'unit_id' => MeasurementUnit::where('abbreviation', 'pc')->firstOrFail()->id,
            'sku' => 'TEA-'.$id, 'name' => 'Tea '.$id, 'barcode' => 1234567800 + $id,
            'category_id' => Category::firstOrCreate(['name' => 'Drinks'])->id, 'selling_price' => 90,
        ]);
    }

    private function stock(Organization $branch, Product $product, float $quantity): BranchStock
    {
        return $branch->branchStocks()->create([
            'product_id' => $product->id, 'quantity' => $quantity, 'reorder_level' => 5,
        ]);
    }

    public function test_staff_only_see_assigned_stock_and_cannot_change_it(): void
    {
        $stock = $this->stock($this->north, $this->tea, 5);
        $this->stock($this->south, $this->tea, 0);
        $this->get('/branch-stocks')->assertRedirect('/login');
        $this->actingAs(User::factory()->create(['role' => 'cashier', 'branch_id' => $this->north->id]));

        $this->get('/branch-stocks?branch_id='.$this->south->id)->assertOk()
            ->assertSeeText('North')->assertDontSeeText(['South', 'Edit level', 'Add Product to Branch'])
            ->assertViewHas('counts', ['in' => 0, 'low' => 1, 'out' => 0]);
        $this->get('/dashboard')->assertOk()
            ->assertViewHas('stats', fn ($stats) => $stats['branch_stocks'] === 1)
            ->assertViewHas('stockChart', fn ($chart) => $chart['labels']->all() === ['Tea 1 (N) · pc']);
        $this->get('/branch-stocks/create')->assertForbidden();
        $this->post('/branch-stocks')->assertForbidden();
        $this->get("/branch-stocks/{$stock->id}/edit")->assertForbidden();
        $this->put("/branch-stocks/{$stock->id}", ['reorder_level' => 99])->assertForbidden();
        $this->assertSame('5.00', $stock->refresh()->reorder_level);

        $this->actingAs(User::factory()->create(['role' => 'staff', 'branch_id' => null]))
            ->get('/branch-stocks')->assertOk()->assertSeeText('No matching stock records.');
    }

    public function test_priority_order_threshold_and_filters_use_the_same_branch_and_product_scope(): void
    {
        $this->stock($this->north, $this->tea, 5.01);
        $this->stock($this->north, $this->product(2), 5);
        $this->stock($this->north, $this->product(3), 0);
        $this->stock($this->south, $this->tea, 4.99);
        $this->actingAs($this->admin);
        $url = '/branch-stocks?branch_id='.$this->north->id;
        $this->get($url)->assertOk()->assertViewHas('counts', ['in' => 1, 'low' => 1, 'out' => 1])
            ->assertSeeTextInOrder(['Tea 3', 'Out of stock', 'Tea 2', 'Low stock', 'Tea 1', 'In stock']);
        $this->get($url.'&status=low')->assertSeeText('Tea 2')->assertDontSeeText(['Tea 1', 'Tea 3']);
        $this->get($url.'&status=out')->assertSeeText('Tea 3')->assertDontSeeText(['Tea 1', 'Tea 2']);
        $this->get($url.'&status=in')->assertSeeText('Tea 1')->assertDontSeeText(['Tea 3', 'Tea 2']);
        $this->get('/branch-stocks?search=1234567801')->assertViewHas('counts', ['in' => 1, 'low' => 1, 'out' => 0]);
    }

    public function test_search_and_status_survive_pagination(): void
    {
        foreach (range(2, 12) as $id) {
            $this->stock($this->north, $this->product($id), 2);
        }
        $this->actingAs($this->admin)->get('/branch-stocks?search=TEA&status=low')
            ->assertOk()->assertSee('search=TEA&status=low&page=2')->assertDontSeeText('TEA-12');
        $this->get('/branch-stocks?search=TEA&status=low&page=2')->assertSeeText('TEA-12');
    }

    public function test_admin_can_start_tracking_once_per_branch_at_zero_with_an_audit_record(): void
    {
        $this->stock($this->south, $this->tea, 15);
        $this->actingAs($this->admin);
        $this->get('/branch-stocks/create?branch_id='.$this->north->id)->assertOk()->assertSeeText('Tea 1');
        $this->get('/branch-stocks/create?branch_id='.$this->south->id)->assertOk()->assertDontSeeText('Tea 1');
        $data = ['branch_id' => $this->north->id, 'product_id' => $this->tea->id, 'reorder_level' => '4.25'];
        $this->post('/branch-stocks', $data + ['quantity' => 500])->assertSessionHasErrors('quantity');
        $this->post('/branch-stocks', $data)->assertSessionHas('success');
        $this->post('/branch-stocks', ['reorder_level' => 9] + $data)->assertSessionHasErrors('product_id');

        $stock = $this->north->branchStocks()->sole();
        $this->assertSame('0.00', $stock->quantity);
        $this->assertSame('4.25', $stock->reorder_level);
        $audit = AuditLog::sole();
        $this->assertSame($stock->id, $audit->entity_id);
        $this->assertSame('initialized_branch_stock', $audit->action);
        $this->assertSame('0.00', $audit->new_values['quantity']);
    }

    public function test_suppliers_inactive_branches_and_missing_products_cannot_be_used(): void
    {
        $this->actingAs($this->admin);
        $this->north->update(['is_active' => false]);
        $supplier = Organization::create(['org_type' => 'supplier', 'code' => 'SUP', 'name' => 'Supplier Co']);
        $this->get('/branch-stocks/create')->assertDontSeeText(['Supplier Co', 'North']);
        foreach ([$this->north, $supplier] as $invalid) {
            $this->post('/branch-stocks', [
                'branch_id' => $invalid->id, 'product_id' => $this->tea->id, 'reorder_level' => 0,
            ])->assertSessionHasErrors('branch_id');
        }
        $this->post('/branch-stocks', [
            'branch_id' => $this->south->id, 'product_id' => 9999, 'reorder_level' => 0,
        ])->assertSessionHasErrors('product_id');
        $this->assertDatabaseCount('branch_stocks', 0);
    }

    public function test_only_valid_level_changes_are_saved_and_audited(): void
    {
        $stock = $this->stock($this->north, $this->tea, 14);
        $this->actingAs($this->admin);
        $url = "/branch-stocks/{$stock->id}";
        $this->get($url.'/edit')->assertOk()->assertSeeText('Tea 1')->assertDontSee('name="quantity"', false);
        foreach ([-1, '3.456', '1e4', 100000000, ''] as $invalid) {
            $this->put($url, ['reorder_level' => $invalid])->assertSessionHasErrors('reorder_level');
        }
        $this->put($url, ['quantity' => 20, 'branch_id' => $this->south->id, 'product_id' => 999, 'reorder_level' => 4])
            ->assertSessionHasErrors(['quantity', 'branch_id', 'product_id']);
        $this->put($url, ['reorder_level' => '14.25'])->assertSessionHas('success');
        $this->assertSame('14.00', $stock->refresh()->quantity);
        $this->assertSame('14.25', $stock->reorder_level);
        $audit = AuditLog::sole();
        $this->assertSame($this->admin->id, $audit->user_id);
        $this->assertSame($this->north->id, $audit->branch_id);
        $this->assertSame('5.00', $audit->old_values['reorder_level']);
        $this->assertSame('14.25', $audit->new_values['reorder_level']);
        $this->delete($url)->assertStatus(405);
        $this->assertModelExists($stock);
    }

    public function test_a_failed_audit_write_rolls_back_the_reorder_change(): void
    {
        $stock = $this->stock($this->north, $this->tea, 10);
        AuditLog::creating(fn () => throw new \RuntimeException('Audit unavailable'));
        $this->withoutExceptionHandling();
        try {
            $this->actingAs($this->admin)->put("/branch-stocks/{$stock->id}", ['reorder_level' => 9]);
            $this->fail('Expected the audit write to fail.');
        } catch (\RuntimeException $exception) {
            $this->assertSame('Audit unavailable', $exception->getMessage());
        }
        $this->assertSame('5.00', $stock->refresh()->reorder_level);
    }
}
