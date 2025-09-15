<?php
namespace App\BookCheckout\Validation;
use App\BookCheckout\CheckoutValidationRequest;
use App\BookCheckout\CheckoutValidationResult;

use App\Contracts\BookCheckout\CheckoutValidationContract;
class BookAvailabilityValidation implements CheckoutValidationContract {
 public function validate(CheckoutValidationRequest $req) : CheckoutValidationResult{

 }
}