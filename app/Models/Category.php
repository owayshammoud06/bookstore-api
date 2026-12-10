<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Category extends Model
{
    protected $fillable = [
        'name'
    ];

    public function books()
    {
        return $this->hasMany(Book::class);
    }


    public static function search(string $categoryName)
    {

        $query = self::query();

        if ($categoryName) {
            $query->where("name", "LIKE", "%{$categoryName}%");
        }

        $query->with('books');
        $query->latest();
        return $query->paginate(12)->withQueryString();
    }
}
