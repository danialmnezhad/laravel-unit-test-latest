<?php
namespace App\Services\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class WebLogin extends LoginStrategy {
   public function get_guard() : string {
    return 'web';
   } 
   public function login_user(User $user, $remember = false) : array{
    try{
      Auth::guard($this->get_guard())->login($user, $remember);  
      /* it is void on successful login */
      return [
        'user'=>$user,
      ];
    }catch(\Exception $exception){
      return [
        'user'=>null,
      ];  
    }
   }
}