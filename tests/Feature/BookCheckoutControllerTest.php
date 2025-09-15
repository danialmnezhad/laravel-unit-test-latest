<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use App\Models\User;
use App\Models\Book;
use App\BookCheckout\Validation\BookAvailabilityValidation;
use App\BookCheckout\Validation\PastCheckoutsValidation;
use App\Models\BookCheckout;

class BookCheckoutControllerTest extends TestCase
{
    use RefreshDatabase;
    protected $book;
    protected $user;

    protected function setUp() : void {
        parent::setUp();
        $this->book = Book::factory()->create();
        $this->user = User::factory()->create();
    }
    private function create_checkout(){
     return BookCheckout::create([
        'user_id'=>$this->user->getKey(), 'book_id'=>$this->book->getKey(),
        'due_date'=>now()->addDays(5),
     ]);   
    }
    public static function get_checkout_test_data(){
      return [
        'succesful checkout'=>[
         'errors'=>[]
        ],
        'fail on book availability'=>[
          'errors'=>[
           BookAvailabilityValidation::ERROR,     
          ]
         ],
         'fail on book availability and recent checkouts'=>[
            'errors'=>[
              BookAvailabilityValidation::ERROR,     
              PastCheckoutsValidation::ERROR
            ]
         ]
      ];  
    }
    #[DataProvider('get_checkout_test_data')]
    public function test_checkout($errors = []): void
    {
     $availability_error_key = BookAvailabilityValidation::ERROR;
     $past_checkouts_error_key = PastCheckoutsValidation::ERROR;
     if(in_array($availability_error_key, $errors)){
      $this->book->update(['is_available'=>false,]);  
     }
     if(in_array($past_checkouts_error_key, $errors)){
      $this->create_checkout();  
     }
     $data = [
        'user_id'=>$this->user->getKey(),
        'book_id'=>$this->book->getKey(),
        'due_date'=>now()->addDays(rand(1,4))
     ];
     $response = $this->post(route('book-checkouts.checkout'), $data);
     $response->assertStatus(302);
     if(empty($errors)){
        $response->assertSessionHas('success_msg');
     }else{
      $session_errors = $response->getSession()->get('errors')->toArray();
      $response->assertSessionHas('failure_msg');
      foreach($errors as $error_key){
        $this->assertTrue(array_key_exists($error_key, $session_errors)); 
      }
     }
    }
}
