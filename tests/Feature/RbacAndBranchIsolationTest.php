<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\Shift;
use App\Models\Transaction;
use App\Models\TransactionNote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacAndBranchIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_staff_cannot_access_admin_only_routes(): void
    {
        $this->seed();

        $cashier = User::where('email', 'cashier@inventorysales.test')->firstOrFail();
        $txn = Transaction::firstOrFail();
        $shift = Shift::firstOrFail();
        $note = TransactionNote::firstOrFail();

        $this->actingAs($cashier)->get('/products/create')->assertForbidden();
        $this->actingAs($cashier)->post('/products', [])->assertForbidden();
        $this->actingAs($cashier)->get('/categories/create')->assertForbidden();
        $this->actingAs($cashier)->get('/suppliers/create')->assertForbidden();
        $this->actingAs($cashier)->get('/branch-stocks/create')->assertForbidden();
        $this->actingAs($cashier)->delete("/transactions/{$txn->id}")->assertForbidden();
        $this->actingAs($cashier)->get("/shifts/{$shift->id}/edit")->assertForbidden();
        $this->actingAs($cashier)->delete("/shifts/{$shift->id}")->assertForbidden();
        $this->actingAs($cashier)->delete("/notes/{$note->id}")->assertForbidden();
    }

    public function test_non_admin_staff_cannot_view_or_mutate_other_branch_transactions_or_shifts(): void
    {
        $this->seed();

        $mainBranch = Organization::where('code', 'BR-MAIN')->firstOrFail();
        $ampBranch = Organization::where('code', 'BR-AMP')->firstOrFail();

        $cashierAmp = User::where('email', 'cashier@inventorysales.test')->firstOrFail();
        $this->assertSame($ampBranch->id, $cashierAmp->branch_id);

        $mainShift = Shift::where('branch_id', $mainBranch->id)->firstOrFail();
        $mainTxn = Transaction::where('shift_id', $mainShift->id)->firstOrFail();

        $ampShift = Shift::where('branch_id', $ampBranch->id)->firstOrFail();
        $ampTxn = Transaction::where('shift_id', $ampShift->id)->firstOrFail();

        // Cross-branch access blocked with 403
        $this->actingAs($cashierAmp)->get("/transactions/{$mainTxn->id}")->assertForbidden();
        $this->actingAs($cashierAmp)->post("/transactions/{$mainTxn->id}/notes", ['note' => 'Unauthorized'])->assertForbidden();
        $this->actingAs($cashierAmp)->get("/shifts/{$mainShift->id}")->assertForbidden();
        $this->actingAs($cashierAmp)->patch("/shifts/{$mainShift->id}/close")->assertForbidden();

        // Own-branch transaction is accessible and listed; other branch is hidden from index
        $this->actingAs($cashierAmp)->get('/transactions')
            ->assertOk()
            ->assertSee($ampTxn->transaction_number)
            ->assertDontSee($mainTxn->transaction_number);

        // Admin can view both branches
        $admin = User::where('email', 'admin@inventorysales.test')->firstOrFail();
        $this->actingAs($admin)->get("/transactions/{$mainTxn->id}")->assertOk();
        $this->actingAs($admin)->get("/transactions/{$ampTxn->id}")->assertOk();
    }
}
