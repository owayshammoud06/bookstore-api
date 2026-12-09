<?php

use App\Http\Controllers\AuthorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;




Route::get('/books', [BookController::class, 'index']);

Route::get('/authors', [AuthorController::class, 'index']);