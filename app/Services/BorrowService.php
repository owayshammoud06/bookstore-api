<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\BorrowItem;
use App\Models\User;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class BorrowService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public static function createBorrow(array $borrowRequest, User $user)
    {


        //
        $idBooks = array_column($borrowRequest['items'], 'book_id');

        // keyBy('id ') => 
        // يعني خلي ال book_id نفسو هو ال ال index 
        // بحيث بقدر اوصل مباشرة من خلال ال id نفسو لل book 
        $books = Book::whereIn('id', $idBooks)->get()->keyBy('id');

        $sumprices = 0;
        foreach ($books as $book) {
            if ($book->quantity > 0) {
                $sumprices += $book->price;
            } else {
                throw ValidationException::withMessages([
                    'quantity' => ['not available'],
                ]);
            }
            if ($book->status == 'pending') {
                throw ValidationException::withMessages([
                    'status' => ['is pending'],
                ]);
            }
        }

        if ($sumprices > $user->wallet->wallet) {
            throw ValidationException::withMessages([
                'wallet' => ['Insufficient wallet balance.'],
            ]);
        }

        $borrow = DB::transaction(function () use ($borrowRequest, $user, $books) {
            $borrow = Borrow::create([
                'user_id' => $user->id,
                'borrow_date' => now(),
                'location' => $borrowRequest['location'] ?? null,
                'payment_info' => $borrowRequest['payment_info'],
                'payment_status' => 'unpaid',
                'status' => 'pending',
            ]);

            foreach ($borrowRequest['items'] as $item) {
                BorrowItem::create([
                    'borrow_id' => $borrow->id,
                    'book_id' => $item['book_id'],
                    'price' => $books[$item['book_id']]->price,
                    'due_date' => $item['due_date'],
                    'return_date' => null,
                ]);
            }

            return $borrow;
        });

        return $borrow;
    }
}
