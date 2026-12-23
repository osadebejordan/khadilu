<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardInertiaTest extends TestCase
{
    use RefreshDatabase;

    public function test_sub_admin_dashboard_includes_financial_props(): void
    {
        $user = User::query()->create([
            'username' => 'shop-manager',
            'full_name' => 'Shop Manager',
            'password' => 'secret',
            'role' => 'sub-admin',
        ]);

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard')
                ->where('canViewFinancials', true)
                ->has('todayRevenue')
                ->has('recentSales')
                ->has('paymentMethodsData'));
    }

    public function test_dashboard_renders_inertia_props_without_exposing_product_prices(): void
    {
        $user = User::query()->create([
            'username' => 'shop-admin',
            'full_name' => 'Shop Admin',
            'password' => 'secret',
            'role' => 'admin',
        ]);

        Product::query()->create([
            'name' => 'Test phone',
            'brand' => 'Khadilu',
            'quality' => 'Original',
            'current_stock' => 0,
            'selling_price' => 500000,
            'cost_price' => 420000,
            'low_stock_threshold' => 2,
        ]);

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard')
                ->where('auth.user.id', $user->id)
                ->where('canViewFinancials', true)
                ->has('lowStockProducts', 1)
                ->where('lowStockProducts.0.name', 'Test phone')
                ->where('lowStockProducts.0.currentStock', 0)
                ->missing('lowStockProducts.0.cost_price')
                ->has('recentSales', 0)
                ->has('recentInflows', 0));
    }
}
