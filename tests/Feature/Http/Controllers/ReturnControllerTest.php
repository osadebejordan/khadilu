<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Product;
use App\Models\StockReturn;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReturnControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_return_can_be_approved_and_stock_is_restored(): void
    {
        $user = $this->createAdminUser();
        $product = $this->createProduct(['current_stock' => 3]);
        $returnItem = $this->createReturn($user, $product, ['quantity' => 2]);

        $response = $this->actingAs($user)
            ->patch(route('returns.status', $returnItem), ['status' => 'Approved']);

        $response->assertRedirect()
            ->assertSessionHas('success', 'Stock return marked as Approved.');
        $this->assertDatabaseHas('stock_returns', [
            'id' => $returnItem->id,
            'status' => 'Approved',
        ]);
        $this->assertSame(5, $product->fresh()->current_stock);
    }

    public function test_rejected_return_cannot_be_approved_later(): void
    {
        $user = $this->createAdminUser();
        $product = $this->createProduct(['current_stock' => 3]);
        $returnItem = $this->createReturn($user, $product, ['status' => 'Rejected', 'quantity' => 2]);

        $response = $this->actingAs($user)
            ->patchJson(route('returns.status', $returnItem), ['status' => 'Approved']);

        $response->assertUnprocessable()
            ->assertJsonPath('errors.status.0', 'Only pending returns can be approved or rejected.');
        $this->assertDatabaseHas('stock_returns', [
            'id' => $returnItem->id,
            'status' => 'Rejected',
        ]);
        $this->assertSame(3, $product->fresh()->current_stock);
    }

    public function test_approved_return_cannot_be_rejected(): void
    {
        $user = $this->createAdminUser();
        $product = $this->createProduct(['current_stock' => 5]);
        $returnItem = $this->createReturn($user, $product, ['status' => 'Approved', 'quantity' => 2]);

        $response = $this->actingAs($user)
            ->patchJson(route('returns.status', $returnItem), ['status' => 'Rejected']);

        $response->assertUnprocessable()
            ->assertJsonPath('errors.status.0', 'Only pending returns can be approved or rejected.');
        $this->assertDatabaseHas('stock_returns', [
            'id' => $returnItem->id,
            'status' => 'Approved',
        ]);
        $this->assertSame(5, $product->fresh()->current_stock);
    }

    private function createAdminUser(): User
    {
        return User::query()->create([
            'username' => 'returns-admin',
            'full_name' => 'Returns Admin',
            'password' => 'test-password',
            'role' => 'admin',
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
     * @param  array<string, mixed>  $attributes
     */
    private function createReturn(User $user, Product $product, array $attributes = []): StockReturn
    {
        return StockReturn::query()->create(array_merge([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'quantity' => 1,
            'refund_amount' => 10,
            'status' => 'Pending',
        ], $attributes));
    }
}
