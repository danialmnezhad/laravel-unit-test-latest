<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookCheckoutController;

Route::get('/', function () {
    return view('welcome');
})->name('home');
Route::get('register', [AuthController::class, 'show_registration_page'])->name('register');
Route::post('register', [AuthController::class, 'register'])->name('register.post');
Route::post('login', [AuthController::class, 'login'])->name('login');
Route::get('login', [AuthController::class, 'show_login_page'])->name('login.page');
Route::as('books.')->prefix('books')->group(function(){
 Route::get('', [BookController::class, 'search'])->name('search');   
 Route::post('', [BookController::class, 'store'])->name('store');   
 Route::group(['prefix'=>"{book_id}"], function(){
  Route::get('details', [BookController::class, 'view_book_details'])->name('details');  
  Route::get('edit', [BookController::class, 'edit'])->name('edit');  
  Route::put('', [BookController::class, 'update'])->name('update');
 });
});
Route::get('new-book', [BookController::class, 'new_book'])->name('new-book');
Route::prefix('book-checkouts')->as('book-checkouts.')->group(function(){
 Route::post('', [BookCheckoutController::class, 'checkout'])->name('checkout');
});