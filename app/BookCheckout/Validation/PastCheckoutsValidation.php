<?php
namespace App\BookCheckout\Validation;
use App\BookCheckout\CheckoutValidationRequest;
use App\BookCheckout\CheckoutValidationResult;
use App\Contracts\BookCheckout\CheckoutValidationContract;
use App\Repositories\BookCheckoutRepository;

class PastCheckoutsValidation implements CheckoutValidationContract {
 public const ERROR = 'past_checkouts'; 
 public function __construct(public readonly CheckoutValidationContract $validation, 
  public readonly BookCheckoutRepository $checkout_repository){

 }   
 public function validate(CheckoutValidationRequest $req) : CheckoutValidationResult{
   $out = $this->validation->validate($req);
   $recent_checkouts_count = $this->checkout_repository->get_recent_checkouts_count($req->user, $req->book);
   if($recent_checkouts_count > 0){
    $out->add_error(static::ERROR, "You have recently checkedout the book {$req->book->title} for {$recent_checkouts_count} time(s)");
   }
   return $out; 
 }
}