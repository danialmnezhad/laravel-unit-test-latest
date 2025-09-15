<?php
namespace App\Services\Book;
use App\Repositories\BookRepository;
use App\Services\File\FileManager\PublicFileManager;
use App\Models\Book;
use App\Contracts\Book\BookDataContract;
use App\Services\Log\LogManager;

class BookService {
  public const IMAGE_PATH = 'books/images';
  public function __construct(public readonly BookRepository $book_repo, 
    public readonly PublicFileManager $public_file_manager, 
    public readonly LogManager $log_manager){
    }
  
  public function create_book(BookDataContract $book_data) : ?Book{
   try{ 
    $injection_data = $this->build_injection_data($book_data);
    return $this->book_repo->create($injection_data);
   }catch(\Exception $ex){
    $this->log_manager->log_exception($ex);
    return null;
   } 
  }
  public function update_book(Book $model, BookDataContract $book_data) : bool{
    try{
     $image_path = $model->image_path;
     $array_data = $this->build_injection_data($book_data);
     $result = $this->book_repo->update($model, $array_data);
     if($result && $image_path && !empty($array_data['image_path'])){
      $this->public_file_manager->delete_file($image_path);
     } 
     return $result;
    }catch(\Exception $ex){
      $this->log_manager->log_exception($ex);
      return false;
    }
  }
  private function build_injection_data(BookDataContract $book_data){
    $image = $book_data->get_image_file();
    $out = [
     'title'=>$book_data->get_title(),
     'description'=>$book_data->get_description(),
     'author'=>$book_data->get_author(),
    ];
    if(!is_null($image)){
     $out['image_path'] = $this->public_file_manager->save_file($image, static::IMAGE_PATH); 
    }
    return $out;
  }
}