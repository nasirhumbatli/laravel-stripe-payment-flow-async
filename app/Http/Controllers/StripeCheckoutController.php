<?php

namespace App\Http\Controllers;

use App\Http\Requests\StripeCheckoutRequest;
use App\Jobs\ProcessStripePayment;
use App\Models\Payment;
use Illuminate\Http\Request;

class StripeCheckoutController extends Controller
{
    public function checkout(StripeCheckoutRequest $request)
    {
        $validatedData = $request->validated();

        $payment = Payment::create([
            'user_id' => $request->user()->id,
            'amount' => $validatedData['amount'],
            'currency' => strtoupper($validatedData['currency']),
            'status' => 'pending',
        ]);

        ProcessStripePayment::dispatch($payment->id, $validatedData['payment_method'])->onQueue('payments');

        return response()->json([
            'status' => 'processing',
            'reference_id' => $payment->id,
        ], 202);
    }
}
