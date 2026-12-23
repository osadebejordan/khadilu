<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\BusinessExpense;
use App\Models\SalesTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_deleting_a_user_preserves_sales_and_expense_history(): void
    {
        $admin = $this->createUser('history-admin', 'admin');
        $staff = $this->createUser('archived-staff');
        $sale = SalesTransaction::query()->create([
            'customer_name' => 'Walk-in Customer',
            'user_id' => $staff->id,
            'total_cart_value' => 100,
            'total_paid' => 100,
            'payment_method' => 'Cash',
        ]);
        $expense = BusinessExpense::query()->create([
            'user_id' => $staff->id,
            'category' => 'Transport',
            'amount' => 25,
            'expense_date' => now()->toDateString(),
        ]);

        $response = $this->actingAs($admin)
            ->delete(route('users.destroy', $staff));

        $response->assertRedirect()
            ->assertSessionHas('success', 'User account deleted.');
        $this->assertSoftDeleted($staff);
        $this->assertDatabaseHas('sales_transactions', [
            'id' => $sale->id,
            'user_id' => $staff->id,
        ]);
        $this->assertDatabaseHas('business_expenses', [
            'id' => $expense->id,
            'user_id' => $staff->id,
        ]);

        $this->get(route('users.index'))
            ->assertOk()
            ->assertDontSee('archived-staff');
    }

    public function test_deleted_user_cannot_log_in(): void
    {
        $admin = $this->createUser('login-admin', 'admin');
        $staff = $this->createUser('retired-staff');

        $this->actingAs($admin)
            ->delete(route('users.destroy', $staff))
            ->assertRedirect();

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->post(route('login'), [
            'username' => 'retired-staff',
            'password' => 'test-password',
        ])
            ->assertRedirect()
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    private function createUser(string $username, string $role = 'staff'): User
    {
        return User::query()->create([
            'username' => $username,
            'full_name' => str($username)->replace('-', ' ')->title()->toString(),
            'password' => 'test-password',
            'role' => $role,
        ]);
    }
}
