<?php

namespace Tests\Unit;
use Mockery;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use App\Contracts\BookCheckout\CheckoutValidationContract;
use App\Services\Log\LogManager;
use App\Repositories\UserRepository;
use App\Repositories\BookRepository;
use App\BookCheckout\CheckoutValidationRequest;
use App\BookCheckout\CheckoutValidationRequestFactory;
use App\Services\BookCheckout\CheckoutService;
use App\Repositories\BookCheckoutRepository;
use App\Contracts\BookCheckout\CheckoutDataContract;
use App\BookCheckout\CheckoutValidationResult;
use App\Models\User;
use App\Models\Book;
use App\Models\BookCheckout;
use Illuminate\Support\Facades\DB;

class BookCheckoutserviceTest extends TestCase
{
    protected $validation;
    protected $user_repo;
    protected $book_repo; 
    protected $validation_request_factory;
    protected $checkout_repo;
    protected $check_data;
    protected $array_data = [
    ];
    protected function setUp() : void {
        parent::setUp();
        $this->array_data = [
            'user_id'=>1, 'book_id'=>2, 'due_date'=>now()->addDays(10),
        ];
        $this->validation = Mockery::mock(CheckoutValidationContract::class);
        $this->log_manager = Mockery::mock(LogManager::class);
        $this->book_repo = Mockery::mock(BookRepository::class);
        $this->validation_request_factory = Mockery::mock(CheckoutValidationRequestFactory::class);
        $this->checkout_repo = Mockery::mock(BookCheckoutRepository::class);
    }
    protected function tearDown() : void {
        parent::tearDown();
        Mockery::close();
    }
    public static function get_checkout_test_data(){
      $exception_result_closure = function($test, $result){
        $test->assertNull($result);
      };
      $validtion_failure_result_closure = function($test, $result){
        $test->assertIsArray($result);
        foreach(['success', 'errors'] as $field){
          $test->assertArrayHasKey($field, $result);
        }
        $test->assertFalse($result['success']);
        $test->assertTrue(!empty($result['errors']));
      };
      $success_result_closure = function($test, $result){
        $test->assertIsArray($result);
        foreach(['success', 'checkout'] as $field){
            $test->assertArrayHasKey($field, $result);
        }
        $test->assertTrue($result['success']);
        $test->assertInstanceOf(BookCheckout::class, $result['checkout']);
      };
      return [
        'raises db exception for failure on user retrieval'=>[
         'step'=>[
            'mocks_method'=>'user_retrieval_step',
            'should_fail'=>true,
         ],
         'result_closure'=>$exception_result_closure,
        ],
        'fails request validation and returns errors'=>[
          'step'=>[
            'mocks_method'=>'request_validation_step',
            'should_fail'=>true,
          ],
          'result_closure'=>$validtion_failure_result_closure,
         ],
         'raise db connection exception for updating book availability flag'=>[
            'step'=>[
             'mocks_method'=>'db_transaction_step',
             'should_fail'=>true,
            ],
            'result_closure'=>$exception_result_closure,
        ],
        'returns a new checkout on successful checkout'=>[
           'step'=>[
            'mocks_method'=>'db_transaction_step',
            'should_fail'=>false,
           ],
           'result_closure'=>$success_result_closure
        ]
      ];  
    }
    #[DataProvider('get_checkout_test_data')]
    public function test_checkout($step = [], \Closure $result_closure): void
    {
      $mocks_method = $step['mocks_method'];
      call_user_func_array([$this, $mocks_method], [$step['should_fail']]);
      $cs = new CheckoutService($this->validation, $this->validation_request_factory,
       $this->user_repo, $this->book_repo, $this->checkout_repo, $this->log_manager);
      $result = $cs->checkout($this->checkout_data);
      $result_closure($this, $result);
    }
    protected function db_transaction_step($should_fail = false){
     $this->request_validation_step(false);   
     DB::shouldReceive('transaction')->once()->andReturnUsing(function($closure) use($should_fail){
      $update_call = $this->book_repo->shouldReceive('update')->once()->
       with($this->book, ['is_available'=>0]);
      if($should_fail){
       $update_call->andThrow(new \Exception('db connection exception for updateing book')); 
       $this->set_log_exception_mock();
      }else{
       $update_call->andReturn(true); 
       $this->checkout_repo->shouldReceive('create_by_checkout_data')->once()->with($this->checkout_data)
        ->andReturn(Mockery::mock(BookCheckout::class));
      }   
      return $closure();
     });
    }
    protected function request_validation_step($should_fail = false){
        $this->user_retrieval_step(false);
        $this->checkout_data->shouldReceive('get_book_id')->once()->andReturn($this->array_data['book_id']);
        $this->book = Mockery::mock(Book::class);
        $this->book_repo->shouldReceive('find_or_fail')->once()->with($this->array_data['book_id'])
         ->andReturn($this->book);
        $validation_request = Mockery::mock(CheckoutValidationRequest::class); 
        $this->validation_request_factory->shouldReceive('create')->once()->
         with($this->user, $this->book)->andReturn($validation_request); 
        $validation_result = Mockery::mock(CheckoutValidationResult::class); 
        $this->validation->shouldReceive('validate')->once()->with($validation_request)
         ->andReturn($validation_result); 
        $to_array_call = $validation_result->shouldReceive('to_array')->once();
        if($should_fail){
          $to_array_call->andReturn(['success'=>false, 'errors'=>['some-error'=>'some error']]);  
        }else{
          $to_array_call->andReturn(['success'=>true, 'errors'=>[]]); 
        }

    }
    protected function user_retrieval_step($should_fail = false){
      $this->checkout_data = Mockery::mock(CheckoutDataContract::class);
      $this->checkout_data->shouldReceive('get_user_id')->once()->andReturn($this->array_data['user_id']);
      $this->user_repo = Mockery::mock(UserRepository::class);
      $user_find_call = $this->user_repo->shouldReceive('find_or_fail')
       ->once()->with($this->array_data['user_id']);
      if($should_fail){
       $user_find_call->andThrow(new \Exception('db exception for user retrieval')); 
       $this->set_log_exception_mock();
      }else{
       $this->user = Mockery::mock(User::class); 
       $user_find_call->andReturn($this->user); 
      }  
    }
    protected function set_log_exception_mock(){
        $this->log_manager->shouldReceive('log_exception')
         ->once()->withArgs(function($ex){
            return $ex instanceof \Exception;
         });
    }
}
