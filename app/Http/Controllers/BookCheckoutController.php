<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\BookCheckoutRequest;
use App\Services\BookCheckout\CheckoutService;
use App\BookCheckout\HttpRequestCheckoutData;
use Log;
class BookCheckoutController extends Controller
{
    public function checkout(BookCheckoutRequest $req, CheckoutService $cs){
        $checkout_data = app(HttpRequestCheckoutData::class, [$req]);
        $result = $cs->checkout($checkout_data);
        if(is_null($result) || !empty($result['errors'])){
          $response = redirect()->back()->with('failure_msg', 'Book checkout failed');
          if(is_array($result)){
           $response->withErrors($result['errors']); 
          }  
          return $response;
        }
        return redirect()->route('books.details', ['book_id'=>$checkout_data->get_book_id()])
         ->with('success_msg', 'Book checkout completed successfuly');
    }
}
