<?php

use App\Http\Controllers\AuthorController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\CategoryController;

Route::get('/books', [BookController::class, 'index']);
Route::get('/authors', [AuthorController::class, 'index']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

Route::post('/borrows', [BorrowController::class, 'store']);

// Route::post('/borrows', [BorrowController::class, 'store'])->middleware('auth:sanctum');

