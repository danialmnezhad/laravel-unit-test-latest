<?php

namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Book;
use PHPUnit\Framework\Attributes\DataProvider;
use Illuminate\Http\UploadedFile;

class BookControllerTest extends TestCase
{
    use RefreshDatabase;
    protected Book $model;
    protected function setUp() : void {
        parent::setUp();
        $this->model = Book::create([
            'title'=>'laravel',
            'author'=>'danialmnezhad',
            'image_path'=>'someimagepath.jpg',
        ]);
    }
    public static function get_book_creation_test_data(){
      $file_factory = UploadedFile::fake();  
      $data = [
        'title'=>'some title',
        'author'=>'some author',
        'image'=>$file_factory->image('image.jpg', 100, 100)
      ];  
      return [
        'successful creation'=>[
            'data'=>$data,
            'should_fail'=>false,
            'expected_error_fields'=>[]
        ],
        'failed validation'=>[
            'data'=>[...$data, 'title'=>'laravel', 'image'=>null],
            'should_fail'=>true,
            'expected_error_fields'=>['title', 'image']
        ]
      ];  
    }
    #[DataProvider('get_book_creation_test_data')]
    public function test_book_creation($data = [], $should_fail = false, 
     $expected_error_fields = []) : void {
        $response = $this->post(route('books.store'), $data);
        $response->assertStatus(302);
        if($should_fail){
         $response->assertSessionHas('failure_msg');   
         $response->assertRedirect(route('new-book'));
         if(!empty($expected_error_fields)){
          $response->assertSessionHas('errors');
          $errors = $response->getSession()->get('errors')->toArray();
          foreach($expected_error_fields as $field){
           $this->assertTrue(in_array($field, array_keys($errors))); 
          }
         }
        }else{
         $response->assertSessionHas('success_msg');
        }
    }   
    public static function get_book_update_test_data(){
     $data = [
        'title'=>'this is new title',
        '_method'=>'PUT'
     ];   
     return [
        'successful update'=>[
            'data'=>$data,
            'should_fail'=>false,
            'expected_error_fields'=>[],
        ],
        'failed validation'=>[
            'data'=>[...$data, 'title'=>'', ],
            'should_fail'=>true,
            'expected_error_fields'=>['title']
        ]
     ];  
    }
    #[DataProvider('get_book_update_test_data')]
    public function test_book_update($data = [], $should_fail = false, 
     $expected_error_fields = []){
      $response = $this->post(route('books.update', ['book_id'=>$this->model->getKey()]), $data);  
      $response->assertStatus(302);
      $response->assertRedirect(route('books.edit', ['book_id'=>$this->model->getKey()]));
      if($should_fail){
       $response->assertSessionHas('failure_msg'); 
       if(!empty($expected_error_fields)){
        $errors = $response->getSession()->get('errors')->toArray();
        foreach($expected_error_fields as $field){
         $this->assertTrue(in_array($field, array_keys($errors)));   
        }
       }
      }else{
       $response->assertSessionHas('success_msg'); 
      }
    }
}
