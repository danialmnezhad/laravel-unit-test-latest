<?php
namespace App\Repositories;
use App\Models\BookCheckout;
use App\Contracts\BookCheckout\CheckoutDataContract;
use App\Models\User;
use App\Models\Book;

class BookCheckoutRepository extends Repository {
 public function __construct(BookCheckout $model){
    parent::__construct($model);
 }
 public function create_by_checkout_data(CheckoutDataContract $checkout_data){
   return $this->create([
    'book_id'=>$checkout_data->get_book_id(),
    'user_id'=>$checkout_data->get_user_id(),
    'due_date'=>$checkout_data->get_due_date(),
   ]); 
 }
 public function get_recent_checkouts_count(User $user, Book $book, $days = 3){
  return $this->model->query()->where('user_id', $user->getKey())
   ->where('book_id', $book->getKey())->where('created_at', '>=', now()->subDays(3))->count();
 }
}