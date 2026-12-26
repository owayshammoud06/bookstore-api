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
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100', 'regex:/^[\p{Arabic}a-zA-Z0-9\s.\-:&+,]+$/u'],
            'category_id' => ['nullable', 'integer', 'min:1'],
        ]);

        $wordSearch = $validated['search'] ?? null;
        // حطينا مشان ما يطلع معنا هيك 
        // => Undefined array key "category_id"
        $categoryId = isset($validated['category_id']) ? (int) $validated['category_id'] : null;

        $books = Book::search($wordSearch, $categoryId);
        return  BookResource::collection($books)
            ->response()
            ->setEncodingOptions(JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
    public function show($id)
    {
        $book = Book::with(['author', 'category'])->find($id);
         if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }


        return new BookResource($book);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|min:1|max:255|unique:books,title',
            'description' => 'string|sometimes|nullable',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|min:0|integer',
            'author_id'   => 'required|integer|exists:authors,id',
            'category_id' => 'required|integer|exists:categories,id',
        ]);
        $book = Book::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'quantity' => $validated['quantity'],
            'author_id'   => $validated['author_id'],
            'category_id' => $validated['category_id'],
        ]);
        return response()->json([
            'message' => 'Create new Book Successfully',
            'Book' => $book
        ], 201);
    }
    public function destroy(Book $book)
    {
        /////////////////بده تعديل لحماية الاستعارات لازم نفحص انه الكتاب ما حدا مستعيره قبل الحذف
        ////////////////تم التعديل بنجاح
$hasActiveBorrow=$book->borrowItems()->whereNull('return_date')->whereHas('borrow',function($q){
    $q->where('status','active');
})->exists();
if($hasActiveBorrow){
    return response()->json([
        'message'=>'cannot delete the book because is borrowed'
    ],409);
}
        $book->delete();
        return response()->json([
            'book' => $book,
            'message' => 'Book deleted Successfully',
        ], 200);
    }
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' =>      'sometimes|required|string|min:1|max:255',
            'description' => 'sometimes|required|nullable|string',
            'price' =>      'sometimes|required|numeric|min:0',
            'quantity' =>   'sometimes|required|min:0|integer',
            'author_id' =>  'sometimes|required|integer|exists:authors,id',
            'category_id' => 'sometimes|required|integer|exists:categories,id',
        ]);
        $book->update($validated);
        return response()->json([
            'message' => 'Updated successfully',
            'book' => $book->fresh(),
        ], 200);
    }
}
