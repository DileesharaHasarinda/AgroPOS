<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerPaymentController extends Controller
{
    public function store(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,card,bank_transfer',
            'note' => 'nullable|string',
        ]);

        if ($validated['amount'] > $customer->due_balance) {
            return back()->withErrors([
                'amount' => 'Payment amount cannot exceed the customer\'s outstanding due of Rs. ' . number_format($customer->due_balance, 2),
            ])->withInput();
        }

        DB::transaction(function () use ($validated, $customer, $request) {
            $remaining = $validated['amount'];

            // Apply payment to oldest unpaid sales first (FIFO)
            $unpaidSales = $customer->sales()
                ->where('due_amount', '>', 0)
                ->lockForUpdate()
                ->oldest()
                ->get();

            foreach ($unpaidSales as $sale) {
                if ($remaining <= 0) {
                    break;
                }

                $amountToApply = min($remaining, $sale->due_amount);

                $sale->increment('paid_amount', $amountToApply);
                $sale->decrement('due_amount', $amountToApply);

                $remaining -= $amountToApply;
            }

            $customer->decrement('due_balance', $validated['amount']);

            CustomerPayment::create([
                'customer_id' => $customer->id,
                'user_id' => $request->user()->id,
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'note' => $validated['note'] ?? null,
            ]);
        });

        return redirect()->route('customers.show', $customer)
            ->with('success', 'Payment of Rs. ' . number_format($validated['amount'], 2) . ' recorded successfully.');
    }
}
