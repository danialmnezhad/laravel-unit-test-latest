<?php
namespace App\Contracts\BookCheckout;
interface CheckoutDataContract {
    public function get_user_id() : int;
    public function get_book_id() : int;
    public function get_due_date() : string;
}
