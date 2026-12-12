<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\AuthorResource;
use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{

    public function index(Request $request)
    {
        $request->validate([
            'searchAuthor' => ['nullable', 'string', 'max:100', 'regex:/^[\p{Arabic}a-zA-Z0-9\s.\'-]+$/u'],
        ]);

        $wordsearch = $request->input('searchAuthor', '');
        $Author = Author::search($wordsearch);


        return  AuthorResource::collection($Author)
            ->response()
            ->setEncodingOptions(JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
