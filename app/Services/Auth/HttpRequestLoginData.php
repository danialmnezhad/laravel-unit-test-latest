<?php
namespace App\Services\Auth;
use App\Contracts\Auth\LoginDataContract;
use Illuminate\Http\Request;
class HttpRequestLoginData implements LoginDataContract {
    public function __construct(public readonly Request $req){}
    public function get_identifier_field() : string {
        return filter_var($this->req->input('login'), FILTER_VALIDATE_EMAIL)
         ? 'email' : 'username';
    }
    public function get_identifier() : string {
        return $this->req->input('login');
    }
    public function get_password() : string {
        return $this->req->input('password');
    }
    public function get_remember() : bool {
        return intval($this->req->input('remember')) === 1;
    }
}