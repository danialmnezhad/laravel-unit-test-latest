<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\BookCheckout\CheckoutValidationContract;
use App\BookCheckout\Validation\BookAvailabilityValidation;
use App\BookCheckout\Validation\PastCheckoutsValidation;
use App\Repositories\BookCheckoutRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CheckoutValidationContract::class, function(){
          $base_validation = app(BookAvailabilityValidation::class);  
          return new PastCheckoutsValidation($base_validation, app(BookCheckoutRepository::class));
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
