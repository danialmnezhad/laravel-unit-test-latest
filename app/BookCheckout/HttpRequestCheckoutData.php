<?php
namespace App\BookCheckout;
use App\Contracts\BookCheckout\CheckoutDataContract;
use App\Http\Requests\BookCheckoutRequest;

class HttpRequestCheckoutData implements CheckoutDataContract {
 public function __construct(public readonly BookCheckoutRequest $req){

 }
 public function get_user_id() : int {
    return intval($this->req->input('user_id'));
 }
 public function get_book_id() : int {
    return intval($this->req->input('book_id'));
 }
 public function get_due_date() : string {
    $due_date = $this->req->input('due_date');
    if(!is_string($due_date)){
     $due_date = $due_date->toDateString();   
    } 
    return $due_date;
 }
}  