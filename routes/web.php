<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Route::post('/book', function () {
    return view('book');
});

// Route to PROCESS the submitted form data
Route::post('/books', [BookController::class, 'store'])->name('books.store');

Route::get('/books', [BookController::class, 'index'])->name('books.index');


// Route to SHOW the "create book" form -NOT WORKING
Route::get('/books/create', [BookController::class, 'create'])->name('books.create');

// Add this new route for show
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

Route::get('/books/{book}', [BookController::class, 'app'])->name('books.app');


