<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\StockReturn;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReturnController extends Controller
{
    public function index(Request $request)
    {
        $returns = StockReturn::with(['product', 'customer', 'user'])->latest()->paginate(20);
        $products = Product::where('is_deleted', false)->orderBy('name', 'asc')->get();
        $customers = Customer::orderBy('name', 'asc')->get();

        return view('returns.index', compact('returns', 'products', 'customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'customer_id' => 'nullable|exists:customers,id',
            'quantity' => 'required|integer|min:1',
            'refund_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'Pending';

        $returnItem = StockReturn::create($validated);
        logActivity('Log Stock Return', 'stock_returns', $returnItem->id, 'Created stock return request');

        return back()->with('success', 'Return request logged (Status: Pending Approval).');
    }

    public function updateStatus(Request $request, StockReturn $returnItem): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:Approved,Rejected',
        ]);

        DB::transaction(function () use ($returnItem, $validated): void {
            $lockedReturn = StockReturn::query()
                ->lockForUpdate()
                ->findOrFail($returnItem->getKey());

            if ($lockedReturn->status !== 'Pending') {
                throw ValidationException::withMessages([
                    'status' => 'Only pending returns can be approved or rejected.',
                ]);
            }

            $newStatus = $validated['status'];

            $lockedReturn->status = $newStatus;
            $lockedReturn->save();

            if ($newStatus === 'Approved') {
                $product = Product::query()
                    ->lockForUpdate()
                    ->findOrFail($lockedReturn->product_id);
                $product->increment('current_stock', $lockedReturn->quantity);
            }

            logActivity('Stock Return Status', 'stock_returns', $lockedReturn->id, "Return #{$lockedReturn->id} marked as {$newStatus}");
        });

        return back()->with('success', "Stock return marked as {$validated['status']}.");
    }
}
