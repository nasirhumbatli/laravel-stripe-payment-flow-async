<?php

namespace App\Jobs;

use App\Contracts\PaymentProcessor;
use App\Models\Payment;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessStripePayment implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public string $paymentId, public string $paymentMethod)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(PaymentProcessor $processor): void
    {
        $payment = Payment::lockForUpdate()->findOrFail($this->paymentId);

        if(in_array($payment->status, ['succeeded', 'failed'])) return;

        $payment->update([
            'status' => 'processing',
        ]);

        $transaction_id = $processor->charge($payment->amount, $payment->currency, $this->paymentMethod, [
            'user_id' => $payment->user_id,
            'payment_id' => $payment->id,
        ]);

        $payment->update([
            'status' => 'succeeded',
            'provider_txn_id' => $transaction_id,
        ]);
    }

    public function failed(\Throwable $exception): void
    {
        if ($payment = Payment::find($this->paymentId)) {
            $payment->update([
                'status' => 'failed',
                'failure_message' => $exception->getMessage(),
            ]);
        }
    }
}
