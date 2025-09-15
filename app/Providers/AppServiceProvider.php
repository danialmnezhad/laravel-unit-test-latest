<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\BookCheckout\CheckoutValidationContract;
use App\BookCheckout\Validation\BookAvailabilityValidation;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CheckoutValidationContract::class, function(){
          return app(BookAvailabilityValidation::class);  
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
