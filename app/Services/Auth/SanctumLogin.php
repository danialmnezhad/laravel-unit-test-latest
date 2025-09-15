<?php
namespace App\Services\Auth;
use App\Models\User;

class SanctumLogin extends LoginStrategy {
  public function get_guard() : string{
    return 'sanctum';
  }  
  public function login_user(User $user, $remember = false) : array{
   try{
    $user->tokens()->delete();
    $token = $user->createToken('sanctum_login')->plainTextToken;
    return [
        'user'=>$user,
        'token'=>$token,
    ]; 
   }catch(\Exception $ex){
    return [
        'user'=>null,
        'token'=>null,
    ]; 
   } 
  }
}