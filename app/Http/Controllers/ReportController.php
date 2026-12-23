<?php

namespace App\Http\Controllers;

use App\Models\BusinessExpense;
use App\Models\CustomerPayment;
use App\Models\Repair;
use App\Models\StockOutflow;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function closingReport(Request $request): View
    {
        $dateStr = $request->get('date', Carbon::today()->toDateString());
        $targetDate = Carbon::parse($dateStr);

        // Sales for selected date
        $sales = StockOutflow::whereDate('created_at', $targetDate)->with(['product', 'user', 'customer'])->get();

        $totalSalesCount = $sales->count();
        $totalSalesRevenue = $sales->sum('total_amount');
        $totalSalesCost = $sales->sum(
            fn (StockOutflow $sale): float => (float) $sale->cost_price * $sale->quantity
        );
        $grossSalesProfit = $totalSalesRevenue - $totalSalesCost;

        // Payment method breakdown
        $cashSales = $sales->where('payment_method', 'Cash')->sum('amount_paid');
        $transferSales = $sales->where('payment_method', 'Transfer')->sum('amount_paid');
        $posSales = $sales->where('payment_method', 'POS')->sum('amount_paid');
        $otherSales = $sales->where('payment_method', 'Other')->sum('amount_paid');

        // Customer Debt Payments received on this date
        $debtPayments = CustomerPayment::whereDate('created_at', $targetDate)->with('customer')->get();
        $totalDebtCollected = $debtPayments->sum('amount');

        // Repairs logged/paid on this date
        $repairs = Repair::whereDate('created_at', $targetDate)->get();
        $totalRepairIncome = $repairs->sum('amount_paid');

        // Business Expenses on this date
        $expenses = BusinessExpense::whereDate('expense_date', $targetDate)->get();
        $totalExpenses = $expenses->sum('amount');

        // Net Cash/Revenue calculation
        $totalCashIn = $cashSales + $totalDebtCollected + $totalRepairIncome;
        $netProfit = $grossSalesProfit - $totalExpenses;

        return view('reports.closing', compact(
            'targetDate',
            'sales',
            'totalSalesCount',
            'totalSalesRevenue',
            'grossSalesProfit',
            'cashSales',
            'transferSales',
            'posSales',
            'otherSales',
            'debtPayments',
            'totalDebtCollected',
            'repairs',
            'totalRepairIncome',
            'expenses',
            'totalExpenses',
            'totalCashIn',
            'netProfit'
        ));
    }

    public function incomeStatement(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $month = $request->get('month', date('m'));

        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        // Total Revenues
        $salesRevenue = StockOutflow::whereBetween('created_at', [$startDate, $endDate])->sum('total_amount');
        $repairRevenue = Repair::whereBetween('created_at', [$startDate, $endDate])->sum('amount_paid');
        $totalGrossRevenue = $salesRevenue + $repairRevenue;

        // Cost of Goods Sold (COGS)
        $cogs = StockOutflow::whereBetween('created_at', [$startDate, $endDate])->sum(DB::raw('cost_price * quantity'));
        $grossProfit = $totalGrossRevenue - $cogs;

        // Operating Expenses
        $expenses = BusinessExpense::whereBetween('expense_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->select('category', DB::raw('SUM(amount) as total'))
            ->groupBy('category')
            ->get();

        $totalOperatingExpenses = $expenses->sum('total');
        $netOperatingIncome = $grossProfit - $totalOperatingExpenses;
        $operatingMarginPct = $totalGrossRevenue > 0 ? round(($netOperatingIncome / $totalGrossRevenue) * 100, 1) : 0;

        return view('reports.income_statement', compact(
            'year',
            'month',
            'startDate',
            'salesRevenue',
            'repairRevenue',
            'totalGrossRevenue',
            'cogs',
            'grossProfit',
            'expenses',
            'totalOperatingExpenses',
            'netOperatingIncome',
            'operatingMarginPct'
        ));
    }
}
