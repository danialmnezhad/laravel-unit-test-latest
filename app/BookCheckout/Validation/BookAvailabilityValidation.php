<?php
namespace App\BookCheckout\Validation;
use App\BookCheckout\CheckoutValidationRequest;
use App\BookCheckout\CheckoutValidationResult;

use App\Contracts\BookCheckout\CheckoutValidationContract;
class BookAvailabilityValidation implements CheckoutValidationContract {
 public const ERROR = 'book_availability';   
 public function validate(CheckoutValidationRequest $req) : CheckoutValidationResult{
  $out = app(CheckoutValidationResult::class);
  if(!$req->book->is_available){
   $out->add_error(static::ERROR, "Book is not available"); 
  }
  return $out;
 }
}