<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\BusinessExpense;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_expense_total_includes_records_from_later_pages(): void
    {
        $user = User::query()->create([
            'username' => 'expense-admin',
            'full_name' => 'Expense Admin',
            'password' => 'test-password',
            'role' => 'admin',
        ]);

        for ($index = 0; $index < 21; $index++) {
            BusinessExpense::query()->create([
                'user_id' => $user->id,
                'category' => 'Transport',
                'amount' => 10,
                'expense_date' => now()->toDateString(),
            ]);
        }

        $response = $this->actingAs($user)->get(route('expenses.index', ['page' => 2]));

        $response->assertOk();
        $this->assertSame(2, $response->viewData('expenses')->currentPage());
        $this->assertSame(210.0, (float) $response->viewData('totalExpenses'));
    }
}
