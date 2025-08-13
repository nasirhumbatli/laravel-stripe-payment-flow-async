<?php

namespace App\Http\Controllers;

use App\Models\Payment;

class PaymentStatusController extends Controller
{
    public function show(Payment $payment)
    {
        return response()->json([
            'reference_id' => $payment->id,
            'status' => $payment->status,
            'provider_txn_id' => $payment->provider_txn_id,
            'amount' => $payment->amount,
            'currency' => $payment->currency,
            'failure_message' => $payment->failure_message,
        ]);
    }
}
