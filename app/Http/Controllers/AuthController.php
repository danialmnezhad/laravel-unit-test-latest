<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\RegistrationRequest;
use App\Services\Auth\RegistrationService;
use App\Services\Auth\WebLogin;
use App\Http\Requests\LoginRequest;
use App\Services\Auth\AuthenticationService;
use App\Services\Auth\HttpRequestLoginData;

class AuthController extends Controller
{
    public function register(RegistrationRequest $req, RegistrationService $rs, WebLogin $weblogin){
     $user = $rs->register($req->validated());
     if($user){
      $weblogin->login_user($user);  
      return redirect()->route('home')->with('success_msg', "Registration completed");  
     }  
     return redirect()->back()->with('failure_msg', 'Registration failed'); 
    }

    public function login(LoginRequest $req, AuthenticationService $as){
        /* we passed validation */
        $login_data = app(HttpRequestLoginData::class, [$req]);
        $login_result = $as->login($login_data, 'web');
        if(is_array($login_result) && array_key_exists('user', $login_result) && 
         !is_null($login_result['user'])){
         return redirect()->route('home')->with('success_msg', "Login successful");   
        }
        return redirect()->route('login')->with('failure_msg', "Login failed");
    }
}
