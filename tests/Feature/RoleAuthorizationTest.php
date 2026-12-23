<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_access_their_selected_workflows(): void
    {
        $this->actingAs($this->createUser('staff'));

        foreach ([
            '/inventory',
            '/inventory/bulk-stock',
            '/sales/pos',
            '/repairs',
        ] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_staff_is_denied_management_and_administration_routes(): void
    {
        $this->actingAs($this->createUser('staff'));

        foreach ([
            '/sales/history',
            '/customers',
            '/returns',
            '/expenses',
            '/reports/closing',
            '/users',
            '/attributes',
            '/audit-log',
            '/inventory/bulk-prices',
            '/inventory/low-stock',
            '/inventory/analyze',
        ] as $path) {
            $this->get($path)
                ->assertRedirect(route('dashboard'))
                ->assertSessionHas('error', 'Access denied. Contact an administrator if you need access.');
        }

        $this->post('/inventory')
            ->assertRedirect(route('dashboard'));
    }

    public function test_staff_inventory_view_hides_cost_and_margin_details(): void
    {
        Product::query()->create([
            'name' => 'Test phone',
            'brand' => 'Khadilu',
            'category' => 'Smartphone',
            'quality' => 'Original',
            'current_stock' => 2,
            'selling_price' => 500,
            'cost_price' => 400,
            'low_stock_threshold' => 1,
        ]);

        $response = $this->actingAs($this->createUser('staff'))
            ->get('/inventory');

        $response->assertOk()
            ->assertSee('Selling Price')
            ->assertDontSee('Cost Price')
            ->assertDontSee('Margin')
            ->assertDontSee('Edit');
    }

    public function test_sub_admin_can_access_management_routes_but_not_administration_routes(): void
    {
        $this->actingAs($this->createUser('sub-admin'));

        foreach ([
            '/inventory',
            '/inventory/bulk-stock',
            '/sales/pos',
            '/repairs',
            '/customers',
            '/returns',
            '/sales/history',
            '/expenses',
            '/reports/closing',
            '/reports/income-statement',
        ] as $path) {
            $this->get($path)->assertOk();
        }

        foreach ([
            '/users',
            '/attributes',
            '/audit-log',
            '/inventory/bulk-prices',
            '/inventory/analyze',
        ] as $path) {
            $this->get($path)->assertRedirect(route('dashboard'));
        }

        $this->get('/customers')
            ->assertSee('Daily closing')
            ->assertSee('Expenses')
            ->assertSee('Returns')
            ->assertDontSee('Manage users');
    }

    public function test_admin_can_access_administration_routes(): void
    {
        $this->actingAs($this->createUser('admin'));

        foreach ([
            '/users',
            '/attributes',
            '/audit-log',
            '/inventory/bulk-prices',
            '/inventory/analyze',
            '/sales/history',
            '/customers',
            '/returns',
            '/expenses',
            '/reports/closing',
        ] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_staff_dashboard_does_not_receive_financial_data(): void
    {
        $this->actingAs($this->createUser('staff'))
            ->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard')
                ->where('canViewFinancials', false)
                ->missing('todayRevenue')
                ->missing('monthRevenue')
                ->missing('totalSellingValue')
                ->missing('totalDebt')
                ->missing('recentSales')
                ->missing('chartValues')
                ->missing('paymentMethodsData'));
    }

    private function createUser(string $role): User
    {
        return User::query()->create([
            'username' => "test-{$role}",
            'full_name' => ucfirst($role).' User',
            'password' => 'test-password',
            'role' => $role,
        ]);
    }
}
