<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupplierManagementTest extends TestCase
{
    use RefreshDatabase;

    private array $details = [
        'code' => 'SUP-TEST',
        'name' => 'Test Wholesale',
        'contact_person' => 'Sample Contact',
        'phone' => '+63 123 456 7890',
        'email' => 'contact@example.test',
        'address' => '12 Sample Street',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_admin_can_create_view_edit_and_delete_an_unused_supplier(): void
    {
        $this->actingAs($this->admin());
        $this->get('/suppliers/create')->assertOk()->assertSeeText('Add Supplier');
        $this->post('/suppliers', ['org_type' => 'branch', 'code' => 'sup-test'] + $this->details)
            ->assertRedirect('/suppliers')->assertSessionHas('success');

        $supplier = Organization::suppliers()->sole();
        $this->assertDatabaseHas('organizations', $this->details + ['org_type' => 'supplier', 'is_active' => true]);
        $this->get('/suppliers')->assertOk()->assertSeeText('Delete supplier');
        $this->get("/suppliers/{$supplier->id}")->assertOk()->assertSeeText(array_values($this->details));
        $this->get("/suppliers/{$supplier->id}/edit")->assertOk()->assertSee('contact@example.test');
        $this->put("/suppliers/{$supplier->id}", [
            'name' => 'Updated Wholesale', 'org_type' => 'branch', 'email' => null,
        ] + $this->details)->assertRedirect('/suppliers')->assertSessionHasNoErrors();

        $this->assertDatabaseHas('organizations', [
            'id' => $supplier->id, 'org_type' => 'supplier', 'name' => 'Updated Wholesale', 'email' => null,
        ]);
        $this->delete("/suppliers/{$supplier->id}")->assertRedirect('/suppliers')->assertSessionHas('success');
        $this->assertModelMissing($supplier);
    }

    public function test_supplier_search_and_pagination_never_include_branches(): void
    {
        Organization::create(['org_type' => 'branch', 'code' => 'BR-TEA', 'name' => 'Tea Branch']);
        foreach (range(1, 11) as $i) {
            Organization::create(['org_type' => 'supplier', 'code' => "SUP-$i", 'name' => sprintf('Tea %02d', $i)]);
        }
        $this->actingAs($this->admin());
        $this->get('/suppliers?search=tea')->assertOk()->assertSeeText('Tea 01')
            ->assertDontSeeText('Tea 11')->assertDontSeeText('Tea Branch')->assertSee('search=tea&page=2');
        $this->get('/suppliers?search=tea&page=2')->assertSeeText('Tea 11')->assertDontSeeText('Tea Branch');
        $this->get('/suppliers?search=SUP-7')->assertSeeText('Tea 07')->assertDontSeeText('Tea 08');
        $this->get('/suppliers?search=BR-TEA')->assertSeeText('No suppliers found.');
    }

    public function test_branch_ids_are_rejected_and_all_organization_codes_are_reserved(): void
    {
        $branch = Organization::create(['org_type' => 'branch', 'code' => 'BR-ONE', 'name' => 'One']);
        $supplier = Organization::create(['org_type' => 'supplier'] + $this->details);
        $this->actingAs($this->admin());
        $this->get("/suppliers/{$branch->id}")->assertNotFound();
        $this->get("/suppliers/{$branch->id}/edit")->assertNotFound();
        $this->put("/suppliers/{$branch->id}", $this->details)->assertNotFound();
        $this->delete("/suppliers/{$branch->id}")->assertNotFound();
        $this->post('/suppliers', $this->details)->assertSessionHasErrors('code');
        $this->put("/suppliers/{$supplier->id}", ['code' => 'br-one'] + $this->details)->assertSessionHasErrors('code');
        $this->assertSame('One', $branch->refresh()->name);
        $this->assertSame('SUP-TEST', $supplier->refresh()->code);
    }

    public function test_invalid_supplier_fields_are_rejected(): void
    {
        $this->actingAs($this->admin())->post('/suppliers', [
            'code' => 'bad code', 'name' => '', 'email' => 'invalid', 'phone' => 'letters',
            'address' => str_repeat('a', 256), 'is_active' => 'maybe',
        ])->assertSessionHasErrors(['code', 'name', 'email', 'phone', 'address', 'is_active']);

        $this->assertDatabaseCount('organizations', 0);
    }

    public function test_guests_must_log_in_and_staff_can_only_look_up_active_names_and_codes(): void
    {
        $supplier = Organization::create(['org_type' => 'supplier'] + $this->details);
        Organization::create(['org_type' => 'supplier', 'code' => 'OLD', 'name' => 'Closed Supplier', 'is_active' => false]);
        $this->get('/suppliers')->assertRedirect('/login');
        $this->actingAs(User::factory()->create(['role' => 'manager']));
        $this->get('/suppliers')->assertOk()->assertSeeText(['SUP-TEST', 'Test Wholesale'])
            ->assertDontSeeText(['Closed Supplier', 'Sample Contact', 'contact@example.test', 'Add Supplier', 'Delete supplier']);
        $this->get('/suppliers/create')->assertForbidden();
        $this->post('/suppliers', $this->details)->assertForbidden();
        $this->get("/suppliers/{$supplier->id}")->assertForbidden();
        $this->get("/suppliers/{$supplier->id}/edit")->assertForbidden();
        $this->put("/suppliers/{$supplier->id}", $this->details)->assertForbidden();
        $this->delete("/suppliers/{$supplier->id}")->assertForbidden();
        $this->assertModelExists($supplier);
    }

    public function test_referenced_supplier_can_be_deactivated_and_reactivated_without_losing_history(): void
    {
        $this->seed();
        $supplier = Organization::suppliers()->has('suppliedTransactions')->firstOrFail();
        $transaction = $supplier->suppliedTransactions()->firstOrFail();
        $this->actingAs($this->admin());
        $this->get("/suppliers/{$supplier->id}")->assertOk()->assertSeeText('cannot be deleted');
        $this->get('/suppliers?search='.$supplier->code)->assertDontSeeText('Delete supplier');
        $this->delete("/suppliers/{$supplier->id}")->assertSessionHas('error');
        $fields = $supplier->only('name', 'code');
        $this->put("/suppliers/{$supplier->id}", $fields + ['is_active' => '0'])->assertSessionHas('success');
        $this->assertFalse(Organization::activeSuppliers()->whereKey($supplier->id)->exists());
        $this->assertTrue($transaction->refresh()->supplier->is($supplier));
        $this->get('/suppliers')->assertSeeText('Inactive');
        $this->put("/suppliers/{$supplier->id}", $fields + ['is_active' => '1'])->assertSessionHas('success');
        $this->assertTrue(Organization::activeSuppliers()->whereKey($supplier->id)->exists());
    }
}
