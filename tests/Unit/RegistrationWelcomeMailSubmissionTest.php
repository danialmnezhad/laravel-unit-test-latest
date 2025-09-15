<?php

namespace Tests\Unit;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;
use Mockery;
use App\Models\User;
use App\Events\UserRegistrationDone;
use App\Mail\WelcomeMail;
use App\Listeners\SendWelcomeMail;
use App\Services\Log\LogManager;
use PHPUnit\Framework\Attributes\DataProvider;

class RegistrationWelcomeMailSubmissionTest extends TestCase
{
    protected function setUp() : void {
        parent::setUp();
    }
    protected function tearDown() : void {
        parent::tearDown();
        Mockery::close();
    }
    public static function get_welcome_mail_submission_test_data(){
        return [
            'successful'=>[
                'is_failed'=>false,
            ],
            'failure'=>[
                'is_failed'=>true,
            ]
        ];
    }
    #[DataProvider('get_welcome_mail_submission_test_data')]
    public function test_welcome_mail_submission($is_failed = false): void
    {
      $user = Mockery::mock(User::class);
      $email = 'danialmnezhad@gmail.com';
      $user->shouldReceive('setAttribute')->once()->with('email', $email)->
       shouldReceive('getAttribute')->once()->andReturn($email);
      $user->email = $email;
      Mail::fake();
      Mail::shouldReceive('to')->once()->with($email)->andReturnSelf();
      $event = Mockery::mock(UserRegistrationDone::class, [$user]);
      $log_manager = Mockery::mock(LogManager::class);
      $mail = Mockery::mock(WelcomeMail::class);
      $listener = new SendWelcomeMail($log_manager, $mail);
      $send_expectation = Mail::shouldReceive('send')->once()->with($mail);
      if($is_failed){
       $send_expectation->andThrow(\Exception::class);
       $log_manager->shouldReceive('log_exception')->once()->withArgs(function($ex){
        return $ex instanceof \Exception;
       }); 
      }
      $listener->handle($event);  
    }
}
