<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\WalletController;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\JsonApi\Concerns\ResolvesJsonApiElements;
use Illuminate\Support\Facades\Route;



///////لتجربة التوكن 
Route:: get('auth',function(){
    return response()->json([
'message'=>'success'],201);})->middleware('auth:sanctum');



Route::get('/authors', [AuthorController::class, 'index']);

Route::get('/books/{id}', [BookController::class, 'show'])->name('books.show');

Route::get('/books', [BookController::class, 'index']);

Route::get('/categories', [CategoryController::class, 'index']);

Route::post('/register', [AuthController::class, 'register']);

Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout',[AuthController::class,'logout'])->middleware('auth:sanctum');

Route::post('/store',[BookController::class,'store']);

Route::delete('/delete/{book}',[BookController::class,'destroy']);

Route::put('/update/{book}',[BookController::class,'update']);

Route::post('/borrows', [BorrowController::class, 'store'])->middleware('auth:sanctum');

Route::get('/wallet', [WalletController::class, 'showUser'])->middleware('auth:sanctum');

Route::post('/wallet/{user}/deposit',[WalletController::class,'deposit'])->middleware('auth:sanctum')->middleware('admin');

Route::post('/author',[AuthorController::class,'addAuthor'])->middleware('admin');







//  Route::middleware('auth:sanctum')->group(function () {
//      Route::post('/logout', [AuthController::class, 'logout']);
//  });

