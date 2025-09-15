<?php
namespace App\Contracts\BookCheckout;
use App\BookCheckout\CheckoutValidationRequest;
use App\BookCheckout\CheckoutValidationResult;

interface CheckoutValidationContract {
    public function validate(CheckoutValidationRequest $req) : CheckoutValidationResult;
}