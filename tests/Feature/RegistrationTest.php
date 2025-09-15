<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;
    public static function get_registration_test_data(){
      $data = ['email'=>'danialmnezhad@gmail.com', 'password'=>'dani',
        'password_confirmation'=>'dani'];  
      return [
        'succeeds and redirects to home page'=>[
            'data'=>$data,
            'should_fail'=>false,
        ],
        'fails validation and redirects to register page'=>[
            'data'=>[...$data, 'email'=>'danialmnezhad'],
            'should_fail'=>true,
        ]
      ];  
    }
    #[DataProvider('get_registration_test_data')]
    public function test_registration($data = [], $should_fail = false): void
    {
        $response = $this->post(route('register.post'), $data);
        if($should_fail){
         $response->assertRedirect(route('register'));
         $response->assertSessionHas('failure_msg');
         $response->assertSessionHasErrors(['email']);   
        }else{
         $response->assertSessionHas('success_msg');
         $response->assertRedirect(route('home'));
        }
    }
}
