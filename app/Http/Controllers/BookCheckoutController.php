<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\BookCheckoutRequest;
use App\Services\BookCheckout\CheckoutService;
use App\BookCheckout\HttpRequestCheckoutData;

class BookCheckoutController extends Controller
{
    public function checkout(BookCheckoutRequest $req, CheckoutService $cs){
        $checkout_data = app(HttpRequestCheckoutData::class, [$req]);
        $result = $cs->checkout($checkout_data);
        return $result;
    }
}
