<?php
namespace App\Services\Auth;
use App\Contracts\Auth\LoginDataContract;
use App\Services\Log\LogManager;
use App\Repositories\UserRepository;
use App\Services\Auth\LoginStrategyFactory;
use Illuminate\Support\Facades\Hash;

class AuthenticationService {
    public function __construct(public readonly UserRepository $user_repo, 
     public readonly LoginStrategyFactory $login_strategy_factory, 
      public readonly LogManager $log_manager){}
    public function login(LoginDataContract $login_data, $guard) : ?array{
      try{
       $identifier_field = $login_data->get_identifier_field();
       $identifer = $login_data->get_identifier();
       $user = $this->user_repo->find_by([
        $identifier_field=>$identifer
       ]);
       if(is_null($user))
         return null;
       $password = $login_data->get_password();
       if(!Hash::check($password, $user->password))
        return null;
       $login_strategy = $this->login_strategy_factory->create($guard); 
       return $login_strategy->login_user($user, $login_data->get_remember());
      }catch(\Exception $ex){
       $this->log_manager->log_exception($ex);
       return null; 
      } 
    }
}