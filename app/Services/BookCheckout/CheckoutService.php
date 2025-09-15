<?php
namespace App\Services\BookCheckout;
use App\Contracts\BookCheckout\CheckoutValidationContract;
use App\Contracts\BookCheckout\CheckoutDataContract;

class CheckoutService {
    public function __construct(public readonly CheckoutValidationContract $validation){
        var_dump($validation);
    }
    public function checkout(CheckoutDataContract $checkout_data){
        dd($checkout_data);
    }
}