<?php
namespace App\BookCheckout;
use App\Models\User;
use App\Models\Book;

class CheckoutValidationRequestFactory{
   public function create(User $user, Book $book){
    return new CheckoutValidationRequest($user, $book);
   } 
}