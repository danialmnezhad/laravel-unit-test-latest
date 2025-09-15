<?php

namespace Tests\Unit;

use Tests\TestCase;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\Log\LogManager;
use App\Services\User\UserCreationService;
use Illuminate\Support\Facades\Hash;

class UserCreationServiceTest extends TestCase
{
    protected function setUp() : void {
        parent::setUp();

    }
    protected function tearDown() : void {
        parent::tearDown();
        Mockery::close();
    }
    public static function get_user_creation_test_data(){
        $data = [
            'email'=>'dani@example.com', 'password'=>'dani'
        ];
        return [
            'successful creation'=>[
                'data'=>$data,
                'should_fail'=>false,
            ],
            'fail and throw excpetion'=>[
                'data'=>$data,
                'should_fail'=>true,
            ]
        ];
    }
    #[DataProvider('get_user_creation_test_data')]
    public function test_example($data = [], $should_fail = false): void
    {
      $final_data = [...$data, 'password'=>'passwordhash'];
      $final_data['name'] = explode('@', $data['email'])[0];
      Hash::shouldReceive('make')->once()->with($data['password'])->andReturn($final_data['password']);
      $user_repo = Mockery::mock(UserRepository::class);
      $log_manager = Mockery::mock(LogManager::class);
      $actual_creation_method_expectation = $user_repo->shouldReceive('create')->
       once()->with($final_data);
      if($should_fail){
       $actual_creation_method_expectation->andThrow(\Exception::class); 
       $log_manager->shouldReceive('log_exception')->once()->withArgs(function($ex){
        return $ex instanceof \Exception;
       });
      }else{    
       $actual_creation_method_expectation->andReturn(Mockery::mock(User::class)); 
      }
      $service = new UserCreationService($user_repo, $log_manager);
      $res = $service->create_user($data);
      if($should_fail){
       $this->assertNull($res); 
      }else{
       $this->assertInstanceOf(User::class, $res); 
      }
    }
}
