<?php

namespace Tests\Unit;
use Mockery;
use Tests\TestCase;
use App\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;
use App\Services\Auth\SanctumLogin;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SanctumLoginTest extends TestCase
{
    protected function setUp() : void{
        parent::setUp();
    }
    protected function tearDown() : void {
        parent::tearDown();
        Mockery::close();
    }
    public static function get_sanctum_login_test_data(){
     return [
        'successful login'=>[
            'should_fail'=>false,
        ],
        'failed login'=>[
            'should_fail'=>true,
        ]
     ];   
    }
    #[DataProvider('get_sanctum_login_test_data')]
    public function test_sanctum_login($should_fail = false): void
    {
        $user = Mockery::mock(User::class);
        $has_many_relation = Mockery::mock(HashMany::class);
        $has_many_relation->shouldReceive('delete')->once();
        $user->shouldReceive("tokens")->once()->andReturn($has_many_relation);
        $create_token_expectation = $user->shouldReceive('createToken')->once()->with("sanctum_login");   
        if($should_fail){
         $create_token_expectation->andThrow(\Exception::class);
        }else{
         $access_token = Mockery::mock(NewAccessToken::class);
         $access_token->plainTextToken = 'sometoken';   
         $create_token_expectation->andReturn($access_token);
        }
        $sanctum_login = new SanctumLogin();
        $result = $sanctum_login->login_user($user, false);
        $this->assertIsArray($result);
        if($should_fail){
          foreach(['user', 'token'] as $field){
           $this->assertNull($result[$field]); 
          }  
        }else{
          $this->assertEquals('sometoken', $result['token']);
          $this->assertInstanceOf(User::class, $result['user']);  
        }
    }
}
