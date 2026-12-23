<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Product;
use App\Models\StockInflow;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use RuntimeException;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_creating_a_product_records_its_initial_stock_inflow(): void
    {
        $user = $this->createAdminUser();
        $payload = $this->validProductPayload();

        $response = $this->actingAs($user)->post(route('inventory.store'), $payload);

        $response->assertRedirect(route('inventory.index'));
        $product = Product::query()->where('name', $payload['name'])->firstOrFail();
        $this->assertDatabaseHas('stock_inflow', [
            'product_id' => $product->id,
            'user_id' => $user->id,
            'quantity' => 5,
            'cost_per_unit' => 80,
            'total_cost' => 400,
            'supplier' => 'Initial Stock',
        ]);
    }

    public function test_product_is_not_saved_if_initial_stock_inflow_creation_fails(): void
    {
        $user = $this->createAdminUser();
        $payload = $this->validProductPayload(['name' => 'Atomic product']);
        $event = 'eloquent.creating: '.StockInflow::class;

        Event::listen($event, static function (): void {
            throw new RuntimeException('Simulated stock inflow failure.');
        });

        try {
            $response = $this->actingAs($user)->post(route('inventory.store'), $payload);
        } finally {
            Event::forget($event);
        }

        $response->assertInternalServerError();
        $this->assertDatabaseMissing('products', ['name' => 'Atomic product']);
        $this->assertDatabaseCount('stock_inflow', 0);
    }

    private function createAdminUser(): User
    {
        return User::query()->create([
            'username' => 'products-admin',
            'full_name' => 'Products Admin',
            'password' => 'test-password',
            'role' => 'admin',
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validProductPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Initial stock product',
            'brand' => 'Khadilu',
            'category' => 'Smartphone',
            'quality' => 'Original',
            'current_stock' => 5,
            'selling_price' => 100,
            'cost_price' => 80,
            'low_stock_threshold' => 2,
        ], $overrides);
    }
}
