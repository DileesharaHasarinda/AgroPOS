<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class POSController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)->where('stock_quantity', '>', 0)->get();
        $customers = Customer::all();

        return view('pos.index', compact('products', 'customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,card,credit,bank_transfer',
        ]);

        return DB::transaction(function () use ($validated, $request) {
            $subtotal = 0;
            $itemsData = [];

            foreach ($validated['items'] as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                if ($product->stock_quantity < $item['quantity']) {
                    abort(422, "Insufficient stock for {$product->name}. Available: {$product->stock_quantity}");
                }

                $lineTotal = $product->selling_price * $item['quantity'];
                $subtotal += $lineTotal;

                $itemsData[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->selling_price,
                    'subtotal' => $lineTotal,
                ];
            }

            $discount = $validated['discount'] ?? 0;
            $tax = $validated['tax'] ?? 0;
            $total = $subtotal - $discount + $tax;
            $paid = $validated['paid_amount'];
            $due = max($total - $paid, 0);

            $sale = Sale::create([
                'invoice_no' => 'INV-' . strtoupper(uniqid()),
                'customer_id' => $validated['customer_id'] ?? null,
                'user_id' => $request->user()->id,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'total' => $total,
                'paid_amount' => $paid,
                'due_amount' => $due,
                'payment_method' => $validated['payment_method'],
                'status' => 'completed',
            ]);

            foreach ($itemsData as $data) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $data['product']->id,
                    'quantity' => $data['quantity'],
                    'unit_price' => $data['unit_price'],
                    'subtotal' => $data['subtotal'],
                ]);

                $data['product']->decrement('stock_quantity', $data['quantity']);
            }

            if ($due > 0 && $sale->customer_id) {
                $sale->customer->increment('due_balance', $due);
            }

            return redirect()->route('sales.show', $sale->id)
                ->with('success', 'Sale completed successfully.');
        });
    }
}
