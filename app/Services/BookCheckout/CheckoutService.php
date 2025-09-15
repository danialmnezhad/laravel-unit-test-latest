<?php
namespace App\Services\BookCheckout;
use App\Contracts\BookCheckout\CheckoutValidationContract;
use App\Contracts\BookCheckout\CheckoutDataContract;
use App\Repositories\UserRepository;
use App\Repositories\BookRepository;
use App\BookCheckout\CheckoutValidationRequest;
use App\BookCheckout\CheckoutValidationRequestFactory;
use Illuminate\Support\Facades\DB;
use App\Repositories\BookCheckoutRepository;
use App\Services\Log\LogManager;

class CheckoutService {
    public function __construct(public readonly CheckoutValidationContract $validation, 
     public readonly CheckoutValidationRequestFactory $validation_request_factory, 
      public readonly UserRepository $user_repo,
      public readonly BookRepository $book_repo, 
      public readonly BookCheckoutRepository $checkout_repo, 
      public readonly LogManager $log_manager){
    }
    public function checkout(CheckoutDataContract $checkout_data) : ?array{
     try{
       $user = $this->user_repo->find_or_fail($checkout_data->get_user_id());
       $book = $this->book_repo->find_or_fail($checkout_data->get_book_id());
       $validation_request = $this->validation_request_factory->create($user, $book);
       $validation_result = $this->validation->validate($validation_request)->to_array();
       if($validation_result['success']){
         $transaction_result = DB::transaction(function() use($book, $checkout_data){
          $this->book_repo->update($book, ['is_available'=>0]);
          return $this->checkout_repo->create_by_checkout_data($checkout_data);
         });
         return [
          'success'=>true,
          'checkout'=>$transaction_result,
         ];
       }
       return $validation_result;
     }catch(\Exception $ex){
      $this->log_manager->log_exception($ex);
      return null;
     }
    }
}