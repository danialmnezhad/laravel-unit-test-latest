<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\BookCheckoutRequest;
use App\Services\BookCheckout\CheckoutService;

class BookCheckoutController extends Controller
{
    public function checkout(BookCheckoutRequest $req, CheckoutService $cs){
             
    }
}
