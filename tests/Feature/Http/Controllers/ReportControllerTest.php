<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerPayment;
use App\Models\Product;
use App\Models\StockOutflow;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_closing_report_counts_amounts_received_instead_of_full_sale_totals(): void
    {
        $this->freezeTime();

        $user = User::query()->create([
            'username' => 'reports-admin',
            'full_name' => 'Reports Admin',
            'password' => 'test-password',
            'role' => 'admin',
        ]);
        $product = Product::query()->create([
            'name' => 'Test phone',
            'brand' => 'Khadilu',
            'category' => 'Smartphone',
            'quality' => 'Original',
            'current_stock' => 4,
            'selling_price' => 100,
            'cost_price' => 80,
            'is_deleted' => false,
        ]);

        StockOutflow::query()->create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'quantity' => 1,
            'cost_price' => 80,
            'price_per_unit' => 100,
            'total_amount' => 100,
            'amount_paid' => 30,
            'customer_name' => 'Cash customer',
            'payment_method' => 'Cash',
        ]);
        StockOutflow::query()->create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'quantity' => 1,
            'cost_price' => 80,
            'price_per_unit' => 50,
            'total_amount' => 50,
            'amount_paid' => 10,
            'customer_name' => 'Transfer customer',
            'payment_method' => 'Transfer',
        ]);
        StockOutflow::query()->create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'quantity' => 1,
            'cost_price' => 80,
            'price_per_unit' => 40,
            'total_amount' => 40,
            'amount_paid' => 15,
            'customer_name' => 'POS customer',
            'payment_method' => 'POS',
        ]);

        $customer = Customer::query()->create([
            'name' => 'Debt customer',
            'type' => 'Retail',
        ]);
        CustomerPayment::query()->create([
            'customer_id' => $customer->id,
            'user_id' => $user->id,
            'amount' => 20,
            'payment_method' => 'Cash',
        ]);

        $response = $this->actingAs($user)
            ->get(route('reports.closing', ['date' => now()->toDateString()]));

        $response->assertOk();
        $this->assertSame(190.0, (float) $response->viewData('totalSalesRevenue'));
        $this->assertSame(-50.0, (float) $response->viewData('grossSalesProfit'));
        $this->assertSame(30.0, (float) $response->viewData('cashSales'));
        $this->assertSame(10.0, (float) $response->viewData('transferSales'));
        $this->assertSame(15.0, (float) $response->viewData('posSales'));
        $this->assertSame(20.0, (float) $response->viewData('totalDebtCollected'));
        $this->assertSame(50.0, (float) $response->viewData('totalCashIn'));
    }
}
