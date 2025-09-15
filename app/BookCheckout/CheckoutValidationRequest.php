<?php
namespace App\BookCheckout;
use App\Models\User;
use App\Models\Book;
class CheckoutValidationRequest{ 
  public function __construct(public readonly User $user, public readonly Book $book){

  } 
   
}