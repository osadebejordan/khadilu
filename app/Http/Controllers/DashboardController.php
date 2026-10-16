<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockOutflow;
use App\Models\StockInflow;
use App\Models\Repair;
use App\Models\BusinessExpense;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();

        // Today sales & revenue
        $todaySales = StockOutflow::whereDate('created_at', $today);
        $todayRevenue = $todaySales->sum('total_amount');
        $todayTxnCount = $todaySales->count();

        // Monthly revenue
        $monthRevenue = StockOutflow::where('created_at', '>=', $startOfMonth)->sum('total_amount');

        // Inventory assets
        $products = Product::where('is_deleted', false)->get();
        $totalProductsCount = $products->count();
        $totalStockUnits = $products->sum('current_stock');
        $totalSellingValue = $products->sum(fn($p) => $p->selling_price * $p->current_stock);
        $totalCostValue = $products->sum(fn($p) => $p->cost_price * $p->current_stock);

        // Outstanding Customer Debt
        $totalDebt = DB::table('view_customer_balances')->where('balance', '>', 0)->sum('balance');

        // Low stock products
        $lowStockProducts = Product::where('is_deleted', false)
            ->whereColumn('current_stock', '<=', 'low_stock_threshold')
            ->orderBy('current_stock', 'asc')
            ->take(5)
            ->get();

        $outOfStockCount = Product::where('is_deleted', false)->where('current_stock', 0)->count();

        // Recent Outflows (Sales)
        $recentSales = StockOutflow::with('product')
            ->latest()
            ->take(6)
            ->get();

        // Recent Inflows (Stock Entry)
        $recentInflows = StockInflow::with('product')
            ->latest()
            ->take(4)
            ->get();

        // 7-Day Sales Performance Chart Data
        $chartLabels = [];
        $chartValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartLabels[] = $date->format('D (d M)');
            $val = StockOutflow::whereDate('created_at', $date)->sum('total_amount');
            $chartValues[] = (float) $val;
        }

        // Payment Method Breakdown for Doughnut Chart
        $paymentMethodsData = [
            'Cash' => (float) StockOutflow::where('created_at', '>=', $startOfMonth)->where('payment_method', 'Cash')->sum('total_amount'),
            'Transfer' => (float) StockOutflow::where('created_at', '>=', $startOfMonth)->where('payment_method', 'Transfer')->sum('total_amount'),
            'POS' => (float) StockOutflow::where('created_at', '>=', $startOfMonth)->where('payment_method', 'POS')->sum('total_amount'),
        ];

        // Repair Status Breakdown for Doughnut Chart
        $repairStatusData = [
            'Received' => Repair::where('status', 'Received')->count(),
            'In-Progress' => Repair::where('status', 'In-Progress')->count(),
            'Ready' => Repair::where('status', 'Ready')->count(),
            'Delivered' => Repair::where('status', 'Delivered')->count(),
        ];

        return view('dashboard', compact(
            'todayRevenue',
            'todayTxnCount',
            'monthRevenue',
            'totalProductsCount',
            'totalStockUnits',
            'totalSellingValue',
            'totalCostValue',
            'totalDebt',
            'lowStockProducts',
            'outOfStockCount',
            'recentSales',
            'recentInflows',
            'chartLabels',
            'chartValues',
            'paymentMethodsData',
            'repairStatusData'
        ));
    }
}
