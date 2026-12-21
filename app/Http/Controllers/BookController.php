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
            'search' => ['nullable', 'string', 'max:100', 'regex:/^[\p{Arabic}a-zA-Z0-9\s\-\.\&\:\+\#]+$/u'],
        ]);

        $request->validate([
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $wordSearch = $request->input('search', '');
        $category_id = null;

        if ($request->filled('category_id')) {
            $category_id =  $request->integer('category_id');
        }
        $books = Book::search($wordSearch, $category_id);
        return  BookResource::collection($books)->additional(['status' => true])
            ->response()
            ->setEncodingOptions(JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }


    public function show(Book $book)
    {

        $book->load('author', 'category');

        return (new BookResource($book))->additional(['status' => true])->response()
            ->setEncodingOptions(JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
