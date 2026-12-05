<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrow extends Model
{
    protected $fillable = [
        'borrow_date',
        'name',
        'location',
        'payment_info',
        'payment_status',
        'status',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(BorrowItem::class);
    }
}
/*
git status
git add .
git commit -m "In Table Borrow add Colum "name" "
git push

*/