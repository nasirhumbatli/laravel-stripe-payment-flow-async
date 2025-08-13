<?php

namespace App\Contracts;

interface PaymentProcessor
{
    public function charge(float $amount, string $currency, string $paymentMethod, array $meta = []): string;
}
