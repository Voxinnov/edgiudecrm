<?php

namespace App\Http\Controllers;

use App\Models\PaymentHistory;
use App\Models\Customer;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    /**
     * Store payment history (full or partial).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'paid_amount' => 'required|numeric|min:0',
            'remarks' => 'nullable|string',
            'paid_at' => 'nullable|date',
        ]);
        $paid_at = Carbon::createFromFormat('m/d/Y', $validated['paid_at'])->format('Y-m-d');
        $paymentHistory = PaymentHistory::create([
            'customer_id' => $validated['customer_id'],
            'amount_paid' =>$validated['paid_amount'],
            'remarks' => $validated['remarks'],
            'paid_at' => $paid_at,
            'created_at' => now(),
            'created_by' => Auth::id(),
        ]);
        $customer = Customer::with('course')->find($validated['customer_id']);
        $customer->fee_paid += $validated['paid_amount'];
        $customer->save();
        return response()->json([
            'success' => true,
            'new_fee_paid' => $customer->fee_paid,
            'balance_fee' => $customer->course->fees-$customer->fee_paid,
            'message' => 'Payment history recorded successfully',
            'data' => $paymentHistory,
        ]);
    }
}
