<?php
namespace App\Services\Auth;
class LoginStrategyFactory {
    public function create($guard){
     return match($guard){
      'web'=>app(WebLogin::class),
      'sanctum'=>app(SanctumLogin::class),  
     }; 
    }
}