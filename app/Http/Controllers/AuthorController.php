<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\AuthorResource;
use App\Models\Author;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Controller\ArgumentResolver\RequestPayloadValueResolver;

class AuthorController extends Controller
{

    public function index(Request $request)
    {
        $request->validate([
            'searchAuthor' => ['string', 'max:100', 'regex:/^[\p{Arabic}a-zA-Z0-9\s.\'-]+$/u'],
        ]);

        $wordsearch = $request->input('searchAuthor', '');
        $Author = Author::search($wordsearch);


        return  AuthorResource::collection($Author)
            ->response()
            ->setEncodingOptions(JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
    public function addAuthor(Request $request){
       $validated= $request->validate([
            'name'=>'required|string|min:2|max:100|unique:authors,name'
        ]);
        $author=Author::create([
            'name'=>$validated['name'],
        ]);
        return response()->json([
            'message'=>'create Author Successfully',
            'author'=>$author
        ],201);

    }
}
