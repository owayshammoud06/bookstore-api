<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;



class CategoryController extends Controller
{

    public function index(Request $request)
    {

        $validated = $request->validate([
            'search' => [
                'nullable',
                'string',
                'regex:/^[a-zA-Z\s]+$/',
                'exists:categories,name',
            ],
        ]);

        $wordSearch = $request->input('search', '');
        $categories = Category::search($wordSearch);
        return  CategoryResource::collection($categories)
            ->response()
            ->setEncodingOptions(JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
