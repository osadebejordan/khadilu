<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Product;
use App\Models\SalesTransaction;
use App\Models\StockOutflow;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_uses_catalog_price_and_decrements_stock(): void
    {
        $user = $this->createStaffUser();
        $product = $this->createProduct([
            'current_stock' => 3,
            'selling_price' => 19.99,
        ]);
        $payload = $this->checkoutPayload($product, 2);

        $response = $this->actingAs($user)->postJson(route('sales.checkout'), $payload);

        $response->assertOk()
            ->assertJsonPath('success', true);

        $transaction = SalesTransaction::query()->firstOrFail();
        $this->assertDatabaseHas('sales_transactions', [
            'id' => $transaction->id,
            'total_cart_value' => 39.98,
        ]);
        $this->assertDatabaseHas('stock_outflow', [
            'transaction_id' => $transaction->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price_per_unit' => 19.99,
            'total_amount' => 39.98,
        ]);
        $this->assertSame(1, $product->fresh()->current_stock);
    }

    public function test_checkout_rejects_client_submitted_price_without_creating_a_sale(): void
    {
        $user = $this->createStaffUser();
        $product = $this->createProduct(['current_stock' => 2]);
        $payload = $this->checkoutPayload($product, 1);
        $payload['cart'][0]['price'] = 0.01;

        $response = $this->actingAs($user)->postJson(route('sales.checkout'), $payload);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('cart.0');

        $this->assertSame(0, SalesTransaction::query()->count());
        $this->assertSame(0, StockOutflow::query()->count());
        $this->assertSame(2, $product->fresh()->current_stock);
    }

    public function test_checkout_rejects_insufficient_stock_without_creating_a_sale(): void
    {
        $user = $this->createStaffUser();
        $product = $this->createProduct(['current_stock' => 1]);
        $payload = $this->checkoutPayload($product, 2);

        $response = $this->actingAs($user)->postJson(route('sales.checkout'), $payload);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('cart');

        $this->assertSame(0, SalesTransaction::query()->count());
        $this->assertSame(0, StockOutflow::query()->count());
        $this->assertSame(1, $product->fresh()->current_stock);
    }

    public function test_checkout_rejects_a_deleted_product(): void
    {
        $user = $this->createStaffUser();
        $product = $this->createProduct([
            'current_stock' => 3,
            'is_deleted' => true,
        ]);
        $payload = $this->checkoutPayload($product, 1);

        $response = $this->actingAs($user)->postJson(route('sales.checkout'), $payload);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('cart');

        $this->assertSame(0, SalesTransaction::query()->count());
        $this->assertSame(0, StockOutflow::query()->count());
        $this->assertSame(3, $product->fresh()->current_stock);
    }

    public function test_checkout_rejects_duplicate_product_lines(): void
    {
        $user = $this->createStaffUser();
        $product = $this->createProduct(['current_stock' => 2]);
        $payload = $this->checkoutPayload($product, 1);
        $payload['cart'][] = [
            'product_id' => $product->id,
            'quantity' => 2,
        ];

        $response = $this->actingAs($user)->postJson(route('sales.checkout'), $payload);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('cart.1.product_id');

        $this->assertSame(0, SalesTransaction::query()->count());
        $this->assertSame(0, StockOutflow::query()->count());
        $this->assertSame(2, $product->fresh()->current_stock);
    }

    public function test_sales_history_totals_include_records_from_later_pages(): void
    {
        $user = User::query()->create([
            'username' => 'sales-history-admin',
            'full_name' => 'Sales History Admin',
            'password' => 'test-password',
            'role' => 'admin',
        ]);
        $product = $this->createProduct();

        for ($index = 0; $index < 26; $index++) {
            StockOutflow::query()->create([
                'product_id' => $product->id,
                'user_id' => $user->id,
                'quantity' => 1,
                'cost_price' => 4,
                'price_per_unit' => 10,
                'total_amount' => 10,
                'customer_name' => 'History customer',
                'payment_method' => 'Cash',
            ]);
        }

        $response = $this->actingAs($user)->get(route('sales.history', ['page' => 2]));

        $response->assertOk();
        $this->assertSame(2, $response->viewData('outflows')->currentPage());
        $this->assertSame(260.0, (float) $response->viewData('totalRevenue'));
        $this->assertSame(104.0, (float) $response->viewData('totalCost'));
        $this->assertSame(156.0, (float) $response->viewData('grossProfit'));
    }

    private function createStaffUser(): User
    {
        return User::query()->create([
            'username' => 'sales-staff',
            'full_name' => 'Sales Staff',
            'password' => 'test-password',
            'role' => 'staff',
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createProduct(array $attributes = []): Product
    {
        return Product::query()->create(array_merge([
            'name' => 'Test phone',
            'brand' => 'Khadilu',
            'category' => 'Smartphone',
            'quality' => 'Original',
            'current_stock' => 4,
            'selling_price' => 100,
            'cost_price' => 80,
            'is_deleted' => false,
        ], $attributes));
    }

    /**
     * @return array<string, mixed>
     */
    private function checkoutPayload(Product $product, int $quantity): array
    {
        return [
            'customer_name' => 'Walk-in Customer',
            'payment_method' => 'Cash',
            'amount_paid' => 20,
            'cart' => [
                [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                ],
            ],
        ];
    }
}
