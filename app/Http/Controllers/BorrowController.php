<?php

namespace App\Http\Controllers;

use App\Http\Resources\BorrowResource;
use Illuminate\Http\Request;
use App\Services\BorrowService;

class BorrowController extends Controller
{


    public function store(Request $request)
    {

        $validated =  $request->validate([
            'location' => ['string', 'nullable', 'max:100', 'regex:/^[\p{Arabic}a-zA-Z0-9\s\-\.\&\:\+\#]+$/u'],
            'payment_info' => ['string', 'required', 'max:100', 'regex:/^[\p{Arabic}a-zA-Z0-9\s\-\.\&\:\+\#]+$/u'],
            'items' => ['array', 'min:1', 'required'],
            'items.*.book_id' => ['integer', 'required', 'exists:books,id', 'distinct'],
            'items.*.due_date' => ['required', 'date_format:Y-m-d', 'after:today', 'before_or_equal:+1 month']
        ]);

        $user = $request->user() ?? \App\Models\User::first();
        $borrow = BorrowService::createBorrow($validated, $user);
        return response()->json([
            'status' => true,
            'message' => 'Borrow request created successfully.',
            'data' => new BorrowResource($borrow->load('items.book')),
        ], 201);
    }
}
