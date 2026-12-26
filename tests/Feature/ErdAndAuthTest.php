<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\BranchStock;
use App\Models\Organization;
use App\Models\Product;
use App\Models\Shift;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ErdAndAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_erd_tables_and_columns_exist(): void
    {
        $this->assertTrue(Schema::hasColumns('organizations', ['id', 'org_type', 'code', 'name']));
        $this->assertTrue(Schema::hasColumns('users', ['id', 'branch_id', 'role', 'name', 'email']));
        $this->assertTrue(Schema::hasColumns('audit_logs', ['id', 'user_id', 'branch_id', 'action', 'entity_type']));
        $this->assertTrue(Schema::hasColumns('categories', ['id', 'name', 'description', 'is_active', 'deleted_at']));
        $this->assertTrue(Schema::hasColumns('measurement_units', ['id', 'name', 'abbreviation']));
        $this->assertTrue(Schema::hasColumns('products', ['id', 'sku', 'barcode', 'name', 'category_id', 'unit_id', 'selling_price']));
        $this->assertTrue(Schema::hasColumns('branch_stocks', ['id', 'branch_id', 'product_id', 'quantity', 'reorder_level']));
        $this->assertTrue(Schema::hasColumns('shifts', ['id', 'branch_id', 'user_id', 'reviewed_by', 'shift_number', 'status']));
        $this->assertTrue(Schema::hasColumns('transactions', ['id', 'shift_id', 'supplier_id', 'posted_by', 'voided_by', 'transaction_type', 'transaction_number', 'status']));
        $this->assertTrue(Schema::hasColumns('transaction_items', ['id', 'transaction_id', 'product_id', 'quantity', 'unit_price']));
    }

    public function test_seeders_and_eloquent_relationships_work(): void
    {
        $this->seed();

        $this->assertGreaterThanOrEqual(2, Organization::count());
        $this->assertGreaterThanOrEqual(3, User::count());
        $this->assertGreaterThanOrEqual(10, Product::count());
        $this->assertGreaterThanOrEqual(10, BranchStock::count());
        $this->assertGreaterThanOrEqual(2, Shift::count());
        $this->assertGreaterThanOrEqual(10, Transaction::count());
        $this->assertGreaterThanOrEqual(10, TransactionItem::count());
        $this->assertGreaterThanOrEqual(2, AuditLog::count());

        $admin = User::where('email', 'admin@paddlerscoffee.test')->firstOrFail();
        $this->assertNotNull($admin->branch);
        $this->assertSame('BR-MAIN', $admin->branch->code);

        $transaction = Transaction::where('transaction_number', 'TXN-20261224-0001')->firstOrFail();
        $this->assertNotNull($transaction->shift);
        $this->assertNotNull($transaction->postedBy);
        $this->assertCount(2, $transaction->items);
        $this->assertNotNull($transaction->items->first()->product);
    }

    public function test_guest_cannot_access_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_user_can_login_view_dashboard_with_charts_and_logout(): void
    {
        $this->withoutVite();
        $this->seed();

        $response = $this->post('/login', [
            'email' => 'admin@paddlerscoffee.test',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Khizha Duquesa')
            ->assertSee('SHF-20261224-001')
            ->assertSee('stockLevelsChart')
            ->assertSee('transactionTypesChart');

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_guest_can_register_as_staff_and_only_admin_can_delete_records(): void
    {
        $this->withoutVite();
        $this->seed();

        $response = $this->post('/register', [
            'name' => 'New Barista',
            'email' => 'barista@paddlerscoffee.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $staff = User::where('email', 'barista@paddlerscoffee.test')->firstOrFail();
        $this->assertSame('staff', $staff->role);
        $this->assertTrue($staff->isStaff());
        $this->assertFalse($staff->isAdmin());
        $this->assertFalse($staff->can('delete-records'));
        $this->assertNotNull($staff->branch_id);

        $admin = User::where('email', 'admin@paddlerscoffee.test')->firstOrFail();
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue($admin->can('delete-records'));
    }

    public function test_authenticated_responses_prevent_back_cache_and_expose_no_tokens(): void
    {
        $this->withoutVite();
        $this->seed();

        $admin = User::where('email', 'admin@paddlerscoffee.test')->firstOrFail();

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertOk();
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');

        $cacheControl = (string) $response->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $cacheControl);
        $this->assertStringContainsString('no-cache', $cacheControl);

        $content = $response->getContent();
        $this->assertStringNotContainsString('Bearer ', $content);
        $this->assertStringNotContainsString('remember_token', $content);

        $this->post('/logout')->assertRedirect('/');

        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/profile')->assertRedirect('/login');
        $this->patch('/profile', ['name' => 'Hack'])->assertRedirect('/login');
        $this->delete('/profile')->assertRedirect('/login');
    }
}
