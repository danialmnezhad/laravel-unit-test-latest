<?php
namespace App\Contracts\Auth;
interface LoginDataContract {
    /* we detect if user is using username or email */
    public function get_identifier_field() : string;
    public function get_identifier() : string;
    public function get_password() : string;
    public function get_remember() : bool;
}