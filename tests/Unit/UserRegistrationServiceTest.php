<?php
namespace Tests\Unit;
use Tests\TestCase;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;
use App\Services\User\UserCreationService;
use App\Models\User;
use App\Services\Log\LogManager;
use App\Services\Auth\RegistrationService;
use Illuminate\Support\Facades\Event;

class UserRegistrationServiceTest extends TestCase
{
    protected function setUp() : void {
        parent::setUp();
    }
    protected function tearDown() : void {
        parent::tearDown();
        Mockery::close();
    }
    public static function get_user_Registration_test_data(){
        $data = ['email'=>'danialmnezhad@example.com', 'password'=>'dani'];
        return [
         'successful registration'=>[
            'data'=>$data,
            'should_fail'=>false,
         ],
         'fail and return null'=>[
            'data'=>$data,
            'should_fail'=>true,
         ]
        ];
    }
    #[DataProvider('get_user_registration_test_data')]
    public function test_user_registration($data = [], $should_fail = false): void
    {
        $log_manager = Mockery::mock(LogManager::class);
        $user_creation = Mockery::mock(UserCreationService::class);
        $creation_expectation = $user_creation->shouldReceive('create_user')->once()->with($data);
        if($should_fail){
         $creation_expectation->andThrow(\Exception::class);   
         $log_manager->shouldReceive('log_exception')->once()->withArgs(function($ex){
           return $ex instanceof \Exception; 
         });
        }else{
         $creation_expectation->andReturn(Mockery::mock(User::class));   
        }
        Event::fake();
        $registration_service = new RegistrationService($user_creation, $log_manager);
        $res = $registration_service->register($data);
        if($should_fail){
          $this->assertNull($res);  
        }else{
          $this->assertInstanceOf(User::class, $res);  
        }
    }
}
