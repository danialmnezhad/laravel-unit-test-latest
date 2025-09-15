<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\BookRequest;
use App\Services\Book\BookService;
use App\Services\Book\HttpRequestBookData;
use App\Models\Book;

class BookController extends Controller
{
    public function store(BookRequest $req, BookService $bs){
      $book_data = app(HttpRequestBookData::class, [$req]);  
      $result = $bs->create_book($book_data);
      return $result; 
    }
    public function update(BookRequest $req, BookService $bs, $book_id){
      $book_data = app(HttpRequestBookData::class, [$req]);
      $model = Book::findOrFail($book_id);
      $result = $bs->update_book($model, $book_data);
      return Book::find($book_id)->toArray();
    }
}
