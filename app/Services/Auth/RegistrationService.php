<?php
namespace App\Services\Auth;
use App\Services\User\UserCreationService;
use App\Services\Log\LogManager;
use App\Models\User;
use App\Events\UserRegistrationDone;

class RegistrationService {
    public function __construct(public readonly UserCreationService $creation_service, 
     public readonly LogManager $log_manager){

    }

    public function register(array $data) : ?User{
      try{
        $out = $this->creation_service->create_user($data);
        if($out){
         UserRegistrationDone::dispatch($out);   
        }
        return $out;
      }catch(\Exception $ex){
       $this->log_manager->log_exception($ex);
       return null; 
      } 
    }
}