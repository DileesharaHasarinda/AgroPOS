<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class POSController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'supplier'])
            ->where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->orderBy('name')
            ->get();

        $customers = Customer::orderBy('name')->get();

        return view('pos.index', compact('products', 'customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.001'],
            'items.*.sale_unit' => ['required', 'in:kg,bag,base'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'tax' => ['nullable', 'numeric', 'min:0'],
            'paid_amount' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:cash,card,credit,bank_transfer'],
        ]);

        return DB::transaction(function () use ($validated, $request) {
            $discount = (float) ($validated['discount'] ?? 0);
            $tax = (float) ($validated['tax'] ?? 0);
            $paidAmount = (float) ($validated['paid_amount'] ?? 0);

            $subtotal = 0;
            $itemsData = [];
            $stockToDeduct = [];

            $productIds = collect($validated['items'])
                ->pluck('product_id')
                ->unique()
                ->values();

            $products = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($validated['items'] as $item) {
                $product = $products[$item['product_id']] ?? null;

                if (!$product) {
                    abort(422, 'Product not found.');
                }

                if (!$product->is_active) {
                    abort(422, "{$product->name} is inactive.");
                }

                $quantity = (float) $item['quantity'];
                $saleUnit = $item['sale_unit'];

                if ($saleUnit === 'bag') {
                    $bagWeight = (float) ($product->bag_weight ?? 0);
                    $bagPrice = (float) ($product->bag_price ?? 0);

                    if ($bagWeight <= 0 || $bagPrice <= 0) {
                        abort(422, "{$product->name} cannot be sold as bags. Please set bag weight and bag price.");
                    }

                    $unitPrice = $bagPrice;
                    $unitLabel = 'Bag';
                    $stockDeducted = $quantity * $bagWeight;
                    $costPrice = (float) $product->cost_price * $bagWeight;
                } else {
                    $kgPrice = (float) ($product->kg_price ?? 0);

                    if ($kgPrice <= 0) {
                        abort(422, "{$product->name} cannot be sold by KG/Unit. This product is configured as bag-only.");
                    }

                    $saleUnit = $product->unit === 'kg' ? 'kg' : 'base';
                    $unitPrice = $kgPrice;
                    $unitLabel = strtoupper($product->unit ?: 'Unit');
                    $stockDeducted = $quantity;
                    $costPrice = (float) $product->cost_price;
                }

                if ($unitPrice <= 0) {
                    abort(422, "{$product->name} selling price is not configured correctly.");
                }

                $lineTotal = $unitPrice * $quantity;
                $subtotal += $lineTotal;

                $stockToDeduct[$product->id] = ($stockToDeduct[$product->id] ?? 0) + $stockDeducted;

                $itemsData[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'sale_unit' => $saleUnit,
                    'unit_label' => $unitLabel,
                    'stock_deducted' => $stockDeducted,
                    'unit_price' => $unitPrice,
                    'cost_price' => $costPrice,
                    'subtotal' => $lineTotal,
                ];
            }

            foreach ($stockToDeduct as $productId => $deductQty) {
                $product = $products[$productId];

                if ((float) $product->stock_quantity < (float) $deductQty) {
                    abort(
                        422,
                        "Insufficient stock for {$product->name}. Available: {$product->stock_quantity} {$product->unit}"
                    );
                }
            }

            if ($discount > $subtotal) {
                abort(422, 'Discount cannot be greater than subtotal.');
            }

            $total = max($subtotal - $discount + $tax, 0);
            $due = max($total - $paidAmount, 0);

            if ($due > 0 && empty($validated['customer_id'])) {
                abort(422, 'Please select a customer when the sale has a due amount.');
            }

            $sale = Sale::create([
                'invoice_no' => $this->generateInvoiceNo(),
                'customer_id' => $validated['customer_id'] ?? null,
                'user_id' => $request->user()->id,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'total' => $total,
                'paid_amount' => $paidAmount,
                'due_amount' => $due,
                'payment_method' => $validated['payment_method'],
                'status' => 'completed',
            ]);

            foreach ($itemsData as $data) {
                $sale->items()->create([
                    'product_id' => $data['product']->id,
                    'quantity' => $data['quantity'],
                    'sale_unit' => $data['sale_unit'],
                    'unit_label' => $data['unit_label'],
                    'stock_deducted' => $data['stock_deducted'],
                    'unit_price' => $data['unit_price'],
                    'cost_price' => $data['cost_price'],
                    'subtotal' => $data['subtotal'],
                ]);
            }

            foreach ($stockToDeduct as $productId => $deductQty) {
                $product = $products[$productId];
                $product->stock_quantity = (float) $product->stock_quantity - (float) $deductQty;
                $product->save();
            }

            if ($due > 0 && $sale->customer_id) {
                $sale->customer->increment('due_balance', $due);
            }

            if ($request->expectsJson() || $request->isJson()) {
                return response()->json([
                    'message' => 'Sale completed successfully.',
                    'redirect' => route('sales.show', $sale->id),
                ]);
            }

            return redirect()
                ->route('sales.show', $sale->id)
                ->with('success', 'Sale completed successfully.');
        });
    }

    private function generateInvoiceNo(): string
    {
        $deviceId = env('DEVICE_ID', 'LOCAL-PC-01');
        $date = now()->format('Ymd');

        $lastSale = Sale::whereDate('created_at', today())
            ->where('invoice_no', 'like', $deviceId . '-' . $date . '-%')
            ->latest('id')
            ->first();

        $nextNumber = $lastSale ? ((int) substr($lastSale->invoice_no, -5)) + 1 : 1;

        return $deviceId . '-' . $date . '-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
    }
}
