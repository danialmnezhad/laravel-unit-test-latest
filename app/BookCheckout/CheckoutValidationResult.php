<?php
namespace App\BookCheckout;
class CheckoutValidationResult{
 protected $errors = [];
 public function add_error($key, $msg){
   $this->errors[$key] = $msg;
   return $this; 
 }   

 public function to_array(){
    return [
     'success'=>empty($this->errors),
     'errors'=>$this->errors,
    ];
 }
}