<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\BookRequest;
use App\Services\Book\BookService;
use App\Services\Book\HttpRequestBookData;
use App\ModelSearch\BookSearch;

class BookController extends Controller
{
    public function store(BookRequest $req, BookService $bs){
      $book_data = app(HttpRequestBookData::class, [$req]);  
      $result = $bs->create_book($book_data);
      if($result){
        return redirect()->back()->with('success_msg', "Book successfuly created");
      }
      return redirect()->back()->with('failure_msg', 'Book creation failed');
    }
    public function update(BookRequest $req, BookService $bs, $book_id){
      $book_data = app(HttpRequestBookData::class, [$req]);
      $model = $bs->book_repo->find_or_fail($book_id);
      $result = $bs->update_book($model, $book_data);
      if($result){
       return redirect()->route('books.edit', ['book_id'=>$book_id])->with('success_msg', 'Book updated successfuly'); 
      }
      return redirect()->route('books.edit', ['book_id'=>$book_id])->with('failure_msg', 'Failed to update book');
    }
    public function search(Request $req, BookSearch $bs){
      $data = $bs->paginate($req->all());
      return view('books.search', compact('data'));
    }
}
