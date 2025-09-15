<?php
namespace Tests\Unit;
use Mockery;
use Tests\TestCase;
use App\Models\User;
use App\Services\Auth\WebLogin;
use Illuminate\Auth\SessionGuard;
use PHPUnit\Framework\Attributes\DataProvider;
use Illuminate\Support\Facades\Auth;

class WebLoginTest extends TestCase
{
    protected function setUp() : void {
        parent::setUp();
    }
    protected function tearDown() : void {
        parent::tearDown();
        Mockery::close();
    }
    public static function get_web_login_test_data(){
        $user = Mockery::mock(User::class);
        return [    
          'successful login'=>[
            'user'=>$user,
            'final_user'=>$user,
            'auth_login_closure'=>function($session_guard) use($user){
              $session_guard->shouldReceive('login')->once()->with($user, false)->
               andReturn(null);  
            }
          ],
          'failure because of exception which happens because of session guard login call'=>[
            'user'=>$user,
            'final_user'=>null,
            'auth_login_closure'=>function($session_guard) use($user){
              $session_guard->shouldReceive('login')->once()->with($user, false)
               ->andThrow(new \Exception('some random exceptio'));  
            }
          ]  
        ];
    }
    #[DataProvider('get_web_login_test_data')]
    public function test_web_login(User $user, ?User $final_user = null, 
     \Closure $auth_login_closure): void
    {
      $weblogin = new WebLogin();
      $session_guard = Mockery::mock(SessionGuard::class);
      Auth::shouldReceive('guard')->once()->with($weblogin->get_guard())
       ->andReturn($session_guard);     
      $auth_login_closure($session_guard);
      $result = $weblogin->login_user($user); 
      $this->assertIsArray($result);
      $this->assertEquals($final_user, $result['user']);
    }
}
