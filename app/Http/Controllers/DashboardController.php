<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Repair;
use App\Models\StockInflow;
use App\Models\StockOutflow;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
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
        $totalSellingValue = $products->sum(fn ($p) => $p->selling_price * $p->current_stock);
        $totalCostValue = $products->sum(fn ($p) => $p->cost_price * $p->current_stock);

        // Outstanding Customer Debt
        $totalDebt = DB::table('view_customer_balances')->where('balance', '>', 0)->sum('balance');

        // Low stock products
        $lowStockProducts = Product::where('is_deleted', false)
            ->whereColumn('current_stock', '<=', 'low_stock_threshold')
            ->orderBy('current_stock', 'asc')
            ->take(5)
            ->get(['id', 'name', 'brand', 'quality', 'current_stock'])
            ->map(fn (Product $product): array => [
                'id' => $product->id,
                'name' => $product->name,
                'brand' => $product->brand,
                'quality' => $product->quality,
                'currentStock' => (int) $product->current_stock,
            ]);

        $outOfStockCount = Product::where('is_deleted', false)->where('current_stock', 0)->count();

        // Recent Outflows (Sales)
        $recentSales = StockOutflow::with('product')
            ->latest()
            ->take(6)
            ->get()
            ->map(fn (StockOutflow $sale): array => [
                'productName' => $sale->product?->name ?? 'Device Item',
                'quality' => $sale->product?->quality,
                'quantity' => (int) $sale->quantity,
                'totalAmount' => (float) $sale->total_amount,
                'customerName' => $sale->customer_name,
                'createdAt' => $sale->created_at->diffForHumans(),
            ]);

        // Recent Inflows (Stock Entry)
        $recentInflows = StockInflow::with('product')
            ->latest()
            ->take(4)
            ->get()
            ->map(fn (StockInflow $inflow): array => [
                'productName' => $inflow->product?->name ?? 'Product',
                'quality' => $inflow->product?->quality ?? 'Original',
                'brand' => $inflow->product?->brand,
                'supplier' => $inflow->supplier,
                'quantity' => (int) $inflow->quantity,
                'createdAt' => $inflow->created_at->diffForHumans(),
            ]);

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

        return Inertia::render('Dashboard', compact(
            'todayRevenue',
            'todayTxnCount',
            'monthRevenue',
            'totalProductsCount',
            'totalStockUnits',
            'totalSellingValue',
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
