<?php

namespace Tests\Unit;
use Tests\TestCase;
use Mockery;
use App\Repositories\BookRepository;
use App\Services\File\FileManager\PublicFileManager;
use App\Models\Book;
use App\Contracts\Book\BookDataContract;
use App\Services\Log\LogManager;
use PHPUnit\Framework\Attributes\DataProvider;
use App\Services\Book\BookService;
use App\Services\File\UploadedFileAdapter;

class BookServiceTest extends TestCase
{
    protected $log_manager;
    protected $book_repo;
    protected $public_file_manager;
    protected function setUp() : void {
        parent::setUp();
        $this->log_manager = Mockery::mock(LogManager::class);
        $this->public_file_manager = Mockery::mock(PublicFileManager::class);
        $this->book_repo = Mockery::mock(BookRepository::class);
        $this->book_data = Mockery::mock(BookDataContract::class);
        $book_data_method_mocks = ['get_title'=>'some title', 'get_author'=>'some author', 
         'get_description'=>'some description'];
        foreach($book_data_method_mocks as $method=>$return_value){
            $this->book_data->shouldReceive($method)->once()->andReturn($return_value);
        } 

    }
    protected function tearDown() : void {
        parent::tearDown();
        Mockery::close();
    }
    public static function get_create_book_test_data(){
        return [
            'successful book creation'=>[
                'should_fail'=>false,
            ],
            'fails because it raises exception'=>[
                'should_fail'=>true
            ]
        ];
    }
    #[DataProvider('get_create_book_test_data')]
    public function test_create_book($should_fail = true): void
    {
      $book_service = new BookService($this->book_repo, $this->public_file_manager, 
       $this->log_manager);
      $file_adapter = Mockery::mock(UploadedFileAdapter::class);
      $this->book_data->shouldReceive('get_image_file')->once()->andReturn($file_adapter);
      $this->public_file_manager->shouldReceive('save_file')->once()->with($file_adapter, BookService::IMAGE_PATH)
       ->andReturn('someimage.jpg');
      $book_repo_create_method_call = $this->book_repo->shouldReceive('create')
       ->once()->withArgs(function($array){
        return is_array($array);
       });
      if($should_fail){
       $book_repo_create_method_call->andThrow(new \Exception('some db connection exception')); 
       $this->log_manager->shouldReceive('log_exception')->once()->withArgs(function($ex){
        return $ex instanceof \Exception;
       });
      }else{
       $book_repo_create_method_call->andReturn(Mockery::mock(Book::class)); 
      }  
      $result = $book_service->create_book($this->book_data);
      if($should_fail){
        $this->assertNull($result);
      }else{
        $this->assertInstanceOf(Book::class, $result);
      }
    }
    public static function get_update_book_test_data(){
     return [
        'successful update1'=>[
         'should_fail'=>false,
         'model_has_image'=>true,
        ],
        'successful update2'=>[
         'should_fail'=>false,
         'model_has_image'=>false,
        ],
        'failed update for exception raise'=>[
           'should_fail'=>true,
           'model_has_image'=>true, 
        ]
     ];   
    }
    #[DataProvider('get_update_book_test_data')]
    public function test_update_book($should_fail = false, $model_has_image = false){
       $book = Mockery::mock(Book::class);
       $image_path = $model_has_image ? "someimage.jpg" : '';
       if($model_has_image){
        $book->shouldReceive('setAttribute')->once()->with('image_path', $image_path);
        $book->image_path = $image_path;
       }
       $book->shouldReceive('getAttribute')->once()->with('image_path')->andReturn($image_path);
       $file_adapter = Mockery::mock(UploadedFileAdapter::class);
       $this->book_data->shouldReceive('get_image_file')->once()->andReturn($file_adapter);
       $this->public_file_manager->shouldReceive('save_file')->once()->with($file_adapter, BookService::IMAGE_PATH)
       ->andReturn('someimagenew.png');
       $book_repo_update_method_call = $this->book_repo->shouldReceive('update')->once()->withArgs(function($book, $array){
        return $book instanceof Book && is_array($array);
       });
       if($should_fail){
        $book_repo_update_method_call->andThrow(new \Exception('some db conenction exception'));
        $this->log_manager->shouldReceive('log_exception')->once()->withArgs(function($ex){
            return $ex instanceof \Exception;
        });
       }else{
        $book_repo_update_method_call->andReturn(true);  
       } 
       if($image_path && !$should_fail){
        $this->public_file_manager->shouldReceive('delete_file')->once()->with($image_path)
         ->andReturn(true);
       }
       $book_service = new BookService($this->book_repo, $this->public_file_manager, 
        $this->log_manager);
       $result = $book_service->update_book($book, $this->book_data); 
       if($should_fail){
        $this->assertFalse($result);
       }else{
        $this->assertTrue($result);
       }
    }
}
