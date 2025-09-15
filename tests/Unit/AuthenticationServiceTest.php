<?php

namespace Tests\Unit;

use Tests\TestCase;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;
use App\Repositories\UserRepository;
use App\Services\Auth\LoginStrategyFactory;
use App\Services\Log\LogManager;
use App\Services\Auth\AuthenticationService;
use App\Contracts\Auth\LoginDataContract;
use Illuminate\Support\Facades\Hash;

class AuthenticationServiceTest extends TestCase
{
    protected function setUp() : void {
        parent::setUp();
    }
    protected function tearDown() : void {
        parent::tearDown();
        Mockery::close();
    }
    public static function get_login_method_test_data(){
      $user_repository = Mockery::mock(UserRepository::class);  
      $log_manager = Mockery::mock(LogManager::class);
      $login_strategy_factory = Mockery::mock(LoginStrategyFactory::class);
      $login_data = Mockery::mock(LoginDataContract::class);
      $identifier_field = 'email';
      $identifier = 'danialmnezhad@gmail.com';
      $password = 'danial';
      $password_hash = 'kdawdkjanw902850328532';
      $login_data->shouldReceive('get_identifier_field')->once()->andReturn($identifier_field);
      $login_data->shouldReceive('get_identifier')->once()->andReturn($identifier);
      $user = Mockery::mock(User::class);
      $user->password = $password_hash;
      return [
        'successful login'=>[
         'user_repository'=>$user_repository,
         'login_strategy_factory'=>$login_strategy_factory,
         'log_manager'=>$log_manager,
         'login_data'=>$login_data,
         'mock_closure'=>function() use($identifier, $identifier_field, $password, $password_hash, $user,
          $user_repository, $login_data, $login_strategy_factory){
          $user_repository->shouldReceive('find_by')->once()->with([
           $identifier_field=>$identifier, 
          ])->andReturn($user);
          $login_data->shouldReceive('get_password')->once()->andReturn($password);
          $weblogin = Mockery::mock(WebLogin::class);
          $login_strategy_factory->shouldReceive('create')->once()->with('web')
           ->andReturn($weblogin);
          Hash::shouldReceive('check')->once()->with($password, $password_hash)->andReturn(true); 
          $remember = false;
          $login_data->shouldReceive('get_remember')->once()->andReturn($remember); 
          $weblogin->shouldReceive('login_user')->once()->with($user, $remember)->andReturn([
            'user'=>$user,
          ]);
         },
         'assert_closure'=>function($test, $result){
            $test->assertIsArray($result);
            $test->assertArrayHasKey('user', $result);
            $test->assertInstanceOf(User::class, $result['user']);
         }
        ],
        'invalid login data'=>[
         'user_repository'=>$user_repository,
         'login_strategy_factory'=>$login_strategy_factory,
         'log_manager'=>$log_manager,
         'login_data'=>$login_data, 
         'mock_closure'=>function() use($user_repository, $identifier, $identifier_field){
           $user_repository->shouldReceive('find_by')->once()->with([
            $identifier_field=>$identifier,
           ])->andReturn(null);
         },
         'assert_closure'=>function($test, $result){
           $test->assertNull($result); 
         }
        ],  
        'exception happens when service connects db'=>[
         'user_repository'=>$user_repository,
         'login_strategy_factory'=>$login_strategy_factory,
         'log_manager'=>$log_manager,
         'login_data'=>$login_data, 
         'mock_closure'=>function() use($user_repository, $identifier, $identifier_field, $log_manager){
          $user_repository->shouldReceive('find_by')->once()->with([
            $identifier_field=>$identifier,
          ])->andThrow(new \Exception("Db connectionn stopped"));  
          $log_manager->shouldReceive('log_exception')->once()->withArgs(function($ex){
            return $ex instanceof \Exception;
          });
         },
         'assert_closure'=>function($test, $result){
          $test->assertNull($result);      
         }
        ]
      ];  
    }
    #[DataProvider('get_login_method_test_data')]
    public function test_login_method(UserRepository $user_repository, LoginStrategyFactory $login_strategy_factory, 
     LogManager $log_manager, LoginDataContract $login_data,\Closure $mock_closure, \Closure $assert_closure): void
    {
      $as = new AuthenticationService($user_repository, $login_strategy_factory, $log_manager);
      $mock_closure();  
      $result = $as->login($login_data, 'web');
      $assert_closure($this, $result);
    }
}
