<?php
namespace App\BookCheckout\Validation;
use App\BookCheckout\CheckoutValidationRequest;
use App\BookCheckout\CheckoutValidationResult;

use App\Contracts\BookCheckout\CheckoutValidationContract;
class BookAvailabilityValidation implements CheckoutValidationContract {
 public function validate(CheckoutValidationRequest $req) : CheckoutValidationResult{
  $out = app(CheckoutValidationResult::class);
  if(!$req->book->is_available){
   $out->add_error("book_availability", "Book is not available"); 
  }
  return $out;
 }
}