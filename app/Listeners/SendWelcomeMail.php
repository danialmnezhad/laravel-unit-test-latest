<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Events\UserRegistrationDone;
use App\Services\Log\LogManager;
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;

class SendWelcomeMail
{
    /**
     * Create the event listener.
     */
    public function __construct(public readonly LogManager $log_manager, 
     public readonly WelcomeMail $mail)
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(UserRegistrationDone $event): void
    {
        try{    
         Mail::to($event->user->email)->send($this->mail);   
        }catch(\Exception $ex){
         $this->log_manager->log_exception($ex);   
        }
    }
}
