<?php

namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Book;
use PHPUnit\Framework\Attributes\DataProvider;
use Illuminate\Http\UploadedFile;
use Database\Factories\BookFactory;
use Illuminate\Pagination\LengthAwarePaginator;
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
    protected function init_list_of_books(){
      foreach(BookFactory::get_titles() as $title){
       foreach(BookFactory::get_authors() as $author){
        foreach([0, 1] as $availability){
          Book::create([
            'title'=>$title, 'author'=>$author, 
            'is_available'=>$availability
          ]);  
        }
       }
      }     
    }
    public static function get_search_test_data(){
      return [
        'search 1'=>[
         'query'=>['s'=>'science', 'author'=>'danial'], 
         'expected_count'=>2,
        ],
        'search 2'=>[
         'query'=>['s'=>'', 'author'=>'famous'],
         'expected_count'=>2 * 2,
        ],
        'search 3'=>[
            'query'=>[],
            'expected_count'=>2 * 2 * 2,
        ]
      ];  
    }
    #[DataProvider('get_search_test_data')]
    public function test_search($query = [], $expected_count = 0){
     $book = Book::first();
     $book->delete();   
     $this->init_list_of_books();   
     $response = $this->get(route('books.search', $query));
     $response->assertStatus(200);
     $response->assertViewIs('books.search');
     $paginator = $response->viewData('data');
     $this->assertInstanceOf(LengthAwarePaginator::class, $paginator);
     $this->assertEquals($expected_count, $paginator->total());
    }
}
