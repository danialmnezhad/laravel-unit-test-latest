<?php
namespace App\Services\Auth;
use App\Models\User;

abstract class LoginStrategy {
 public abstract function get_guard() : string;
 public abstract function login_user(User $user, $remember = false) : array;   
}