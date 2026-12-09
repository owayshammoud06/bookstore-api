<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;


class Author extends Model
{
    protected $fillable = [
        'name'
    ];

    public function books()
    {
        return $this->hasMany(Book::class);
    }

    public static function search(?string $AuthorToSearch = null)
    {

        $query = self::query();
        if ($AuthorToSearch) {
            $query->where("name", "LIKE", "%{$AuthorToSearch}%");
        }
        $query->with('books');
        $query->latest();
        return $query->paginate(12)->withQueryString();
    }
}
