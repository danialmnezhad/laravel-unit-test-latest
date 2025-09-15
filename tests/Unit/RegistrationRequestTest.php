<?php

namespace Tests\Unit;

use Tests\TestCase;
use Mockery;
use Illuminate\Validation\Factory;
use Illuminate\Translation\Translator;
use Illuminate\Translation\ArrayLoader;
use PHPUnit\Framework\Attributes\DataProvider;
use App\Http\Requests\RegistrationRequest;
use Illuminate\Validation\DatabasePresenceVerifier;
use Illuminate\Http\Exceptions\HttpResponseException;

class RegistrationRequestTest extends TestCase
{
    protected $validator_factory;
    protected function setUp() : void {
        parent::setUp();
        $this->validator_factory = new Factory(new Translator(new ArrayLoader, 'en'));
        
    }
    protected function tearDown() : void {
        parent::tearDown();
        Mockery::close();
    }
    public static function get_failedValidation_method_test_data(){
        return [
         'fail json validation'=>[
            'is_json'=>true,
         ],
         'fail web'=>[
            'is_json'=>false,
         ]
        ];
    }
    #[DataProvider('get_failedValidation_method_test_data')]
    public function test_failedValidation_method($is_json = false){
      $request = Mockery::mock(RegistrationRequest::class)->makePartial();
      $request->shouldReceive('expectsJson')->once()->andReturn($is_json);
      $validator = $this->validator_factory->make(['email'=>''], $request->rules());
      $validator->passes();
      $reflection_method = new \ReflectionMethod($request, 'failedValidation');
      try{
       $reflection_method->invoke($request, $validator); 
      }catch(HttpResponseException $ex){
        $response = $ex->getResponse();
        $errors = $is_json ? json_decode($response->getContent(), true)['errors'] : $response->getSession()->get('errors')->toArray();
        $failure_msg = $is_json ? json_decode($response->getContent(), true)['failure_msg'] : $response->getSession()->get('failure_msg');
        $this->assertTrue(!empty($errors));
        $this->assertEquals($failure_msg, "Registration failed");
        $this->assertEquals($is_json ? 422 : 302, $response->getStatusCode());
        if(!$is_json){
         $this->assertEquals(route('register'), $response->getTargetUrl());    
        }
      } 
    }
    public static function get_validation_test_data(){
        $data = ['email'=>'dani@example.com', 'password'=>'dani', 'password_confirmation'=>'dani'];
        return [
           'successful validation'=>[
                'data'=>$data,
                'should_fail'=>false,
                'set_presence_verifier'=>true,
                'uinque_rule_failures'=>['email'=>false,],
                'expected_error_fields'=>[]
            ],
            'email is required'=>[
                'data'=>[...$data, 'email'=>''],
                'should_fail'=>true,
                'set_presence_verifier'=>false,
                'uinque_rule_failures'=>[],
                'expected_error_fields'=>['email']
            ],
            'email is invalid'=>[
                'data'=>[...$data, 'email'=>'daw'],
                'should_fail'=>true,
                'set_presence_verifier'=>false,
                'uinque_rule_failures'=>[],
                'expected_error_fields'=>['email']
            ],
            'email is too long'=>[
                'data'=>[...$data, 'email'=>bin2hex(openssl_random_pseudo_bytes(intval(255/2))).'@example.com'],
                'should_fail'=>true,
                'set_presence_verifier'=>false,
                'uinque_rule_failures'=>[],
                'expected_error_fields'=>['email']
            ],
            'email is not uniques'=>[
                'data'=>$data,
                'should_fail'=>true,
                'set_presence_verifier'=>true,
                'uinque_rule_failures'=>['email'=>true],
                'expected_error_fields'=>['email']
            ],
            'password is required'=>[
                'data'=>[...$data, 'password'=>''],
                'should_fail'=>true,
                'set_presence_verifier'=>true,
                'uinque_rule_failures'=>['email'=>false],
                'expected_error_fields'=>['password']
            ],  
            'password confirmation is required'=>[
                'data'=>[...$data, 'password_confirmation'=>''],
                'should_fail'=>true,
                'set_presence_verifier'=>true,
                'uinque_rule_failures'=>['email'=>false],
                'expected_error_fields'=>['password']
            ],
            'password and confirmation do not match'=>[
                'data'=>[...$data, 'password_confirmation'=>'someotherpass'],
                'should_fail'=>true,
                'set_presence_verifier'=>true,
                'uinque_rule_failures'=>['email'=>false],
                'expected_error_fields'=>['password']
            ],
        ];
    }
    #[DataProvider('get_validation_test_data')]
    public function test_validation($data = [], $should_fail = false, $set_presence_verifier = true,
     $uinque_rule_failures = [], $expected_error_fields = []): void
    {
       $request = new RegistrationRequest;
       $presence_verifier = null;
       if($set_presence_verifier){
        $presence_verifier = Mockery::mock(DatabasePresenceVerifier::class);
        $presence_verifier->shouldReceive('setConnection')->once();
        $this->validator_factory->setPresenceVerifier($presence_verifier);
       } 
       if($presence_verifier){
        foreach($uinque_rule_failures as $field=>$is_failed){
         $res = $presence_verifier->shouldReceive('getCount')->once()->with('users', $field, $data[$field], null, null, []);   
         if($is_failed){
            $res->andReturn(1);
         }else{
            $res->andReturn(0);
         }
        }
       }
       $validator = $this->validator_factory->make($data, $request->rules());
       $is_failed = $validator->fails();
       $errors = $validator->errors()->toArray();
       if($should_fail){
        $this->assertTrue($is_failed);
        foreach($expected_error_fields as $field){
            $this->assertTrue(in_array($field, array_keys($errors)));
        }
       }else{
        $this->assertFalse($is_failed);
        $this->assertEquals(0, count($errors));
       }
    }
}
