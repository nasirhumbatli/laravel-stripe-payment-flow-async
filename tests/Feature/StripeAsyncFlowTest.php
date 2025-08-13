<?php

use App\Models\User;
use App\Models\Payment;
use App\Jobs\ProcessStripePayment;
use App\Contracts\PaymentProcessor;

it('enqueues a job and return a reference_id', function () {
    Bus::fake();

    $user = User::factory()->create();

    $response = $this->actingAs($user, 'sanctum')->postJson(route('checkout.stripe'), [
        'amount' => 14.56,
        'currency' => 'USD',
        'payment_method' => 'pm_fake'
    ]);

    $response->assertStatus(202)->assertJsonStructure([
        'status',
        'reference_id',
    ]);

    $reference_id = $response->json('reference_id');

    $this->assertDatabaseHas('payments', [
        'id' => $reference_id,
        'status' => 'pending',
        'amount' => 14.56,
        'currency' => 'USD',
    ]);

    Bus::assertDispatched(ProcessStripePayment::class, fn($job) => $job->paymentId === $reference_id);
});

it('job marks payment succeed(processor fake', function () {
    $user = User::factory()->create();
    $payment = Payment::create([
        'user_id' => $user->id,
        'amount' => 34.22,
        'currency' => 'EUR',
        'status' => 'pending',
    ]);

    $fakeProcessor = new class implements PaymentProcessor {
        public function charge(float $amount, string $currency, string $paymentMethod, array $meta = []): string
        {
            return 'txn_id_success23lkjf';
        }
    };

    $this->app->instance(PaymentProcessor::class, $fakeProcessor);

    (new ProcessStripePayment($payment->id, 'pm_fake'))->handle(app(PaymentProcessor::class));

    $this->assertDatabaseHas('payments', [
        'id' => $payment->id,
        'user_id' => $user->id,
        'status' => 'succeeded',
        'amount' => 34.22,
        'currency' => 'EUR',
    ]);
});

it('job failed stores failure', function () {
    $user = User::factory()->create();
    $payment = Payment::create([
        'user_id' => $user->id,
        'amount' => 50,
        'currency' => 'EUR',
        'status' => 'pending',
    ]);

    $fakeProcessor = new class implements PaymentProcessor {
        public function charge(float $amount, string $currency, string $paymentMethod, array $meta = []): string
        {
            throw new RuntimeException('Card declined');
        }
    };

    $this->app->instance(PaymentProcessor::class, $fakeProcessor);

    $job = new ProcessStripePayment($payment->id, 'pm_fake');

    try {
        $job->handle(app(PaymentProcessor::class));
    } catch (Throwable $e) {
        (new ProcessStripePayment($payment->id, 'pm_fake'))->failed($e);
    }

    $this->assertDatabaseHas('payments', [
        'id' => $payment->id,
        'user_id' => $user->id,
        'amount' => 50,
        'currency' => 'EUR',
        'status' => 'failed',
        'failure_message' => 'Card declined',
    ]);
});
