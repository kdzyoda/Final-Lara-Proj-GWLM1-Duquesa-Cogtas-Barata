<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MeasurementUnit;
use App\Models\Organization;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MeasurementUnitManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_admin_can_create_edit_and_delete_an_unused_unit(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->get('/measurement-units/create')->assertOk()->assertSeeText('Add Measurement Unit');
        $this->post('/measurement-units', ['name' => 'Bottle', 'abbreviation' => 'btl'])
            ->assertRedirect('/measurement-units')->assertSessionHas('success');
        $unit = MeasurementUnit::where('abbreviation', 'btl')->sole();
        $url = "/measurement-units/{$unit->id}";
        $this->get('/measurement-units?search=btl')->assertOk()
            ->assertSeeText(['Bottle', 'Delete unit'])->assertDontSeeText('Kilogram');
        $this->get($url)->assertOk()->assertSeeText('No products use this unit.');
        $this->get($url.'/edit')->assertOk()->assertSee('Bottle');
        $this->put($url, ['name' => 'Bottle', 'abbreviation' => 'bt'])->assertSessionHas('success');
        $this->assertSame('bt', $unit->refresh()->abbreviation);
        $this->delete($url)->assertSessionHas('success');
        $this->assertModelMissing($unit);
    }

    public function test_units_require_unique_names_and_abbreviations_and_valid_lengths(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $unit = MeasurementUnit::where('abbreviation', 'pc')->sole();
        foreach ([
            ['name' => '', 'abbreviation' => ''],
            ['name' => ' kilogram ', 'abbreviation' => ' L '],
            ['name' => str_repeat('a', 51), 'abbreviation' => str_repeat('x', 16)],
        ] as $invalid) {
            $this->post('/measurement-units', $invalid)->assertSessionHasErrors(['name', 'abbreviation']);
        }
        $this->put("/measurement-units/{$unit->id}", ['name' => 'Box', 'abbreviation' => 'KG'])
            ->assertSessionHasErrors(['name', 'abbreviation']);
        $this->assertSame('Piece', $unit->refresh()->name);
    }

    public function test_guests_must_log_in_and_staff_have_read_only_access_to_units(): void
    {
        $unit = MeasurementUnit::firstOrFail();
        $url = "/measurement-units/{$unit->id}";
        $this->get('/measurement-units')->assertRedirect('/login');
        $this->get($url)->assertRedirect('/login');
        $this->actingAs(User::factory()->create(['role' => 'manager']));
        $this->get('/measurement-units')->assertOk()->assertSeeText('Kilogram')
            ->assertDontSeeText(['Add Unit', 'Delete unit', 'Edit']);
        $this->get($url)->assertOk()->assertDontSeeText('Edit Unit');
        $this->get('/measurement-units/create')->assertForbidden();
        $this->post('/measurement-units')->assertForbidden();
        $this->get($url.'/edit')->assertForbidden();
        $this->put($url)->assertForbidden();
        $this->delete($url)->assertForbidden();
        $this->assertModelExists($unit);
    }

    public function test_unit_search_preserves_pagination(): void
    {
        foreach (range(1, 11) as $id) {
            MeasurementUnit::create(['name' => sprintf('Pack %02d', $id), 'abbreviation' => "p$id"]);
        }
        $this->actingAs(User::factory()->create())->get('/measurement-units?search=pack')
            ->assertOk()->assertSeeText('Pack 01')->assertDontSeeText('Pack 11')->assertSee('search=pack&page=2');
        $this->get('/measurement-units?search=pack&page=2')->assertSeeText('Pack 11');
    }

    public function test_products_require_a_valid_unit_and_labels_follow_renames_without_converting_stock(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $data = [
            'sku' => 'BEAN-01', 'name' => 'Roasted Beans', 'barcode' => '012345678901',
            'category_id' => Category::create(['name' => 'Coffee'])->id, 'selling_price' => '200.00',
        ];
        $kg = MeasurementUnit::where('abbreviation', 'kg')->sole();
        $url = "/measurement-units/{$kg->id}";
        $this->get('/products/create')->assertOk()->assertSee('name="unit_id"', false)->assertSeeText('Kilogram (kg)');
        $this->post('/products', $data)->assertSessionHasErrors('unit_id');
        $this->post('/products', $data + ['unit_id' => 9999])->assertSessionHasErrors('unit_id');
        $this->post('/products', $data + ['unit_id' => $kg->id])->assertSessionHas('success');
        $product = Product::sole();
        $this->assertTrue($product->unit->is($kg));
        $this->get("/products/{$product->id}/edit")->assertOk()->assertSee('value="'.$kg->id.'" selected', false);
        $this->put("/products/{$product->id}", $data + ['unit_id' => 9999])->assertSessionHasErrors('unit_id');
        $this->get($url)->assertOk()->assertSeeText(['Roasted Beans', 'cannot be deleted']);
        $this->get('/measurement-units?search=Kilogram')->assertDontSeeText('Delete unit');
        $this->delete($url)->assertSessionHas('error');
        $this->assertModelExists($kg);

        $branch = Organization::create(['name' => 'Main', 'code' => 'BR-MAIN', 'org_type' => 'branch']);
        $stock = $product->branchStocks()->create(['branch_id' => $branch->id, 'quantity' => 3.5, 'reorder_level' => 2]);
        $this->get('/branch-stocks')->assertOk()->assertSeeText(['3.50 kg', '2.00 kg']);
        $this->put($url, ['name' => 'Kilogram', 'abbreviation' => 'KG'])->assertSessionHas('success');
        $this->get("/products/{$product->id}")->assertOk()->assertSeeText(['Kilogram (KG)', '3.50 KG', '2.00 KG']);
        $this->get("/branch-stocks/{$stock->id}/edit")->assertOk()->assertSeeText('Reorder Level (KG)');
        $this->assertSame('3.50', $stock->refresh()->quantity);
        $this->assertSame('200.00', $product->refresh()->selling_price);
    }
}
