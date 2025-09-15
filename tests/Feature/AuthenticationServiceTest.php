<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;

class AuthenticationServiceTest extends TestCase
{
    use RefreshDatabase;

    public static function get_login_test_data(){
      $login = ['login'=>'danialmnezhad@gmail.com', 'password'=>'danial'];
      $response = ['status'=>302, 'redirect_routename'=>'home', 'session_msg_key'=>'success_msg'];
      return [
        'successful email login'=>[
            'data'=>$login, 
            'response'=>$response,
        ],
        'successful uesrname login'=>[
            'data'=>['login'=>'danialmnezhad', 'password'=>'danial'],
            'response'=>$response,
        ],
        'failed login for invalid user'=>[
            'data'=>[...$login, 'login'=>'danialmnezhad1'],
            'response'=>[...$response, 'redirect_routename'=>'login.page', 'session_msg_key'=>'failure_msg'],
        ],
        'failed login because of invalid request'=>[
            'data'=>[...$login, 'login'=>''],
            'response'=>[...$response, 'redirect_routename'=>'login.page', 'session_msg_key'=>'failure_msg']
        ]
      ];  
    }
    #[DataProvider('get_login_test_data')]
    public function test_login($data = [], $response = []): void
    {
        $user = User::create([
            'email'=>'danialmnezhad@gmail.com',
            'name'=>'danialmnezhad', 
            'username'=>'danialmnezhad',
            'password'=>\Hash::make('danial')
        ]);
        $login_response = $this->post(route('login'), $data);
        $login_response->assertStatus($response['status']);
        $login_response->assertSessionHas($response['session_msg_key']);
        $login_response->assertRedirect(route($response['redirect_routename']));
    }
    
}
