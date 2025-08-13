<?php

namespace App\Services;

use App\Contracts\PaymentProcessor;
use Stripe\StripeClient;

class StripeProcessor implements PaymentProcessor
{
    public function __construct(private StripeClient $client)
    {
    }

    public function charge(float $amount, string $currency, string $paymentMethod, array $meta = []): string
    {
        $amountInCents = (int) round($amount * 100);

        $intent = $this->client->paymentIntents->create([
            'amount' => $amountInCents,
            'currency' => strtolower($currency),
            'payment_method' => $paymentMethod,
            'confirm' => true,
            'confirmation_method' => 'automatic',
            'metadata' => $meta,
        ]);

        if ($intent->status !== 'succeeded') {
            throw new \RuntimeException('Stripe status:' . $intent->status);
        }

        return $intent->id;
    }
}
