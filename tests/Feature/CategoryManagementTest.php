<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MeasurementUnit;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    private array $product = [
        'sku' => 'BRE-001', 'barcode' => '012345678901', 'name' => 'Rye Loaf', 'selling_price' => '85.50',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->product['unit_id'] = MeasurementUnit::where('abbreviation', 'pc')->firstOrFail()->id;
    }

    public function test_admin_can_manage_delete_and_restore_unused_categories(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->get('/categories/create')->assertOk()->assertSeeText('Add Category');
        $this->post('/categories', ['name' => 'Bread', 'description' => 'Freshly baked', 'is_active' => '1'])
            ->assertRedirect('/categories')->assertSessionHas('success');
        $category = Category::sole();
        $url = "/categories/{$category->id}";
        $this->get('/categories')->assertOk()->assertSeeText(['Freshly baked', 'Delete category']);
        $this->get($url.'/edit')->assertOk()->assertSee('Bread');
        $this->put($url, ['name' => 'Bread', 'is_active' => '0'])->assertSessionHas('success');
        $this->assertFalse($category->refresh()->is_active);
        $this->delete($url)->assertSessionHas('success');
        $this->assertSoftDeleted($category);
        $this->get($url)->assertNotFound();
        $this->get('/categories')->assertDontSeeText('Bread');
        $this->get('/categories?deleted=1')->assertOk()->assertSeeText(['Bread', 'Restore']);
        $this->post('/categories', ['name' => 'Bread'])->assertSessionHasErrors('name');
        $this->patch($url.'/restore')->assertSessionHas('success');
        $this->assertFalse(Category::sole()->is_active);
    }

    public function test_staff_can_only_browse_active_categories(): void
    {
        $active = Category::create(['name' => 'Bread']);
        $inactive = Category::create(['name' => 'Retired', 'is_active' => false]);
        $deleted = Category::create(['name' => 'Removed']);
        $deleted->delete();
        $url = "/categories/{$active->id}";

        $this->get('/categories')->assertRedirect('/login');
        $this->actingAs(User::factory()->create(['role' => 'manager']));
        $this->get('/categories?deleted=1')->assertOk()->assertSeeText('Bread')
            ->assertDontSeeText(['Retired', 'Removed', 'Add Category', 'Delete category', 'Edit']);
        $this->get($url)->assertOk()->assertDontSeeText('Edit Category');
        $this->get("/categories/{$inactive->id}")->assertNotFound();
        $this->get('/categories/create')->assertForbidden();
        $this->post('/categories', ['name' => 'New'])->assertForbidden();
        $this->get($url.'/edit')->assertForbidden();
        $this->put($url, ['name' => 'Changed'])->assertForbidden();
        $this->delete($url)->assertForbidden();
        $this->patch("/categories/{$deleted->id}/restore")->assertForbidden();
        $this->assertSame('Bread', Category::findOrFail($active->id)->name);
    }

    public function test_validation_search_and_pagination(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $other = Category::create(['name' => 'Bread']);
        foreach (range(1, 11) as $i) {
            Category::create(['name' => sprintf('Snack %02d', $i)]);
        }
        $this->post('/categories', ['name' => ' bread '])->assertSessionHasErrors('name');
        $this->post('/categories', ['name' => '', 'description' => str_repeat('a', 256), 'is_active' => 'invalid'])
            ->assertSessionHasErrors(['name', 'description', 'is_active']);
        $this->put("/categories/{$other->id}", ['name' => 'Snack 02'])->assertSessionHasErrors('name');
        $this->get('/categories?search=snack')->assertOk()->assertSeeText('Snack 01')
            ->assertDontSeeText(['Bread', 'Snack 11'])->assertSee('search=snack&page=2');
        $this->get('/categories?search=snack&page=2')->assertSeeText('Snack 11');
    }

    public function test_product_forms_and_search_use_category_links_and_protect_referenced_categories(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $category = Category::create(['name' => 'Bread']);
        $other = Category::create(['name' => 'Dinner']);
        $url = "/categories/{$category->id}";
        $this->get('/products/create')->assertOk()->assertSee('name="category_id"', false)->assertSeeText('Bread');
        $this->post('/products', $this->product + ['category_id' => $category->id])->assertSessionHas('success');
        $product = Product::sole();
        $this->assertTrue($product->category->is($category));
        $this->get($url)->assertOk()->assertSeeText('Rye Loaf');
        $this->delete($url)->assertSessionHas('error');
        $this->assertNotSoftDeleted($category);
        $this->put($url, ['name' => 'Bakery', 'is_active' => '0'])->assertSessionHas('success');
        $this->get('/products?search=Bakery')->assertOk()->assertSeeText('Rye Loaf');
        $this->get('/products?search=Bread')->assertDontSeeText('Rye Loaf');
        $this->get("/products/{$product->id}")->assertSeeText('Bakery');
        $this->get('/products/create')->assertDontSeeText('Bakery');
        $this->get("/products/{$product->id}/edit")->assertOk()->assertSeeText('Bakery (inactive)');
        $this->put("/products/{$product->id}", $this->product + ['category_id' => $category->id])->assertSessionHas('success');
        $this->put("/products/{$product->id}", $this->product + ['category_id' => $other->id])->assertSessionHas('success');
        $this->put("/products/{$product->id}", $this->product + ['category_id' => $category->id])->assertSessionHasErrors('category_id');
        $this->assertTrue($product->refresh()->category->is($other));
        $this->delete($url)->assertSessionHas('success');
    }

    public function test_invalid_inactive_and_deleted_categories_cannot_be_assigned_to_new_products(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $inactive = Category::create(['name' => 'Retired', 'is_active' => false]);
        $deleted = Category::create(['name' => 'Removed']);
        $deleted->delete();
        foreach ([null, 999, $inactive->id, $deleted->id] as $id) {
            $this->post('/products', $this->product + ['category_id' => $id])->assertSessionHasErrors('category_id');
        }
        $this->assertDatabaseCount('products', 0);
    }
}
