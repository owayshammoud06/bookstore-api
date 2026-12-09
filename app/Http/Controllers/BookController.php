<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;



class BookController extends Controller
{

    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'regex:/^[\p{Arabic}a-zA-Z\s]+$/u'],
        ]);
        $wordSearch = $request->input('search', '');
        $books = Book::search($wordSearch);
        return  BookResource::collection($books)
            ->response()
            ->setEncodingOptions(JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
