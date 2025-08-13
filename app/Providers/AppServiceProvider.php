<?php

namespace App\Providers;

use App\Contracts\PaymentProcessor;
use App\Services\StripeProcessor;
use Illuminate\Support\ServiceProvider;
use Stripe\StripeClient;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(StripeClient::class, fn () => new StripeClient(config('services.stripe.secret_key')));
        $this->app->bind(PaymentProcessor::class, StripeProcessor::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
