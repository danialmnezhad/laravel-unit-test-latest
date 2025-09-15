<?php

namespace Tests\Unit;

use Tests\TestCase;
use Mockery;
use App\Http\Requests\BookRequest;
use Illuminate\Validation\DatabasePresenceVerifier;
use Illuminate\Validation\Factory as ValidatorFactory;
use Illuminate\Translation\Translator;
use Illuminate\Routing\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Illuminate\Http\UploadedFile;

class BookRequestTest extends TestCase
{
    protected function tearDown() : void {
        parent::tearDown();
        Mockery::close();
    }
    public static function get_validation_test_data(){
      $file_factory = UploadedFile::fake();  
      $data = ['title'=>'book title', 'author'=>'danial mnezhad', 'description'=>'some desc',
       'image'=>$file_factory->image('file.jpg', 100, 100)];
      /* we use non-null book_id to imply that operation is updateing a book 
       and not creating */
      return [
        'successful validation for store operation'=>[
            'data'=>$data,
            'set_presence_verifier'=>true,
            'route_params'=>['book_id'=>null],
            'unique_rule_validations'=>[
                'title'=>['should_fail'=>false,]
            ],
            'expected_error_fields'=>[],
        ],
        'successful validation for update operation'=>[
            'data'=>[...$data, 'image'=>null],
            'set_presence_verifier'=>true,
            'route_params'=>['book_id'=>12],
            'unique_rule_validations'=>[
                'title'=>['should_fail'=>false,]
            ],
            'expected_error_fields'=>[],
        ],
        'failure for required title'=>[
           'data'=>[...$data, 'title'=>''],
            'set_presence_verifier'=>false,
            'route_params'=>['book_id'=>null],
            'unique_rule_validations'=>[
                'title'=>['should_fail'=>false,]
            ],
            'expected_error_fields'=>['title'], 
        ],
        'failure for required author and invalid image file'=>[
             'data'=>[...$data, 'author'=>'', 'image'=>$file_factory->image('file.webp', 100, 100)],
            'set_presence_verifier'=>true,
            'route_params'=>['book_id'=>null],
            'unique_rule_validations'=>[
                'title'=>['should_fail'=>false,]
            ],
            'expected_error_fields'=>['author', 'image'], 
        ],
      ];  
    }
    #[DataProvider('get_validation_test_data')]
    public function test_validation($data = [], $set_presence_verifier = false, $route_params = [], 
     $unique_rule_validations = [], $expected_error_fields = []): void
    {
      $should_fail = !empty($expected_error_fields);  
      $req = new BookRequest;
      $translator = Mockery::mock(Translator::class);
      $translator->shouldReceive('get');
      $validator_factory = new ValidatorFactory($translator);  
      $presence_verifier = null;
      if($set_presence_verifier){
       $presence_verifier = Mockery::mock(DatabasePresenceVerifier::class);
       $presence_verifier->shouldReceive('setConnection')->once()->with(null); 
       $validator_factory->setPresenceVerifier($presence_verifier);
      }
      if($presence_verifier && !empty($unique_rule_validations)){
        $book_id = null;
        if(!empty($route_params) && array_key_exists('book_id', $route_params)){
          $book_id = $route_params['book_id'];  
        }
        foreach($unique_rule_validations as $field=>$field_rules){
         $method_mock = $presence_verifier->shouldReceive('getCount')->once()->
          with('books', $field, $data[$field], $book_id, 'id', []);
         if($field_rules['should_fail']){
           $method_mock->andReturn(1); 
         }else{
           $method_mock->andReturn(0); 
         }  
        }
      }
      if(!empty($route_params)){
       $req->setRouteResolver(function() use($route_params){
        $route = Mockery::mock(Route::class);
        foreach($route_params as $param=>$value){
          $route->shouldReceive('parameter')->once()->with($param, null)->andReturn($value);  
        }
        return $route;
       }); 
      }
      $validator = $validator_factory->make($data, $req->rules());
      $passes = $validator->passes();
      if($should_fail){
       $this->assertFalse($passes); 
       $errors = $validator->errors()->toArray();
       $this->assertTrue(!empty($errors));
       foreach($expected_error_fields as $field){
        $this->assertArrayHasKey($field, $errors);
       }
      }else{
       $this->assertTrue($passes); 
      }
    }
}
