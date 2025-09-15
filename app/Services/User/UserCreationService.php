<?php
namespace App\Services\User;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\Log\LogManager;
use Illuminate\Support\Facades\Hash;

class UserCreationService {
    public function __construct(public readonly UserRepository $user_repo, 
     public readonly LogManager $log_manager){

     }
     private function hash_password($password){
        return Hash::make($password);
     }
     private function extract_name_from_email($email){
       [$name, $domain] = explode('@', $email);
       return $name; 
     }
     public function create_user(array $data) : ?User{
        try{
         $data['password'] = $this->hash_password($data['password']);
         $data['name'] = $this->extract_name_from_email($data['email']); 
         return $this->user_repo->create($data);
        }catch(\Exception $ex){
         $this->log_manager->log_exception($ex);
         return null;
        }
     }
}