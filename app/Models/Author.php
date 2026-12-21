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

    public static function search(?string $authorToSearch = null)
    {

        $query = self::query();
        trim($authorToSearch);

        if ($authorToSearch) {
            $query->where("name", "LIKE", "%{$authorToSearch}%");
        }
        $query->with('books');
        $query->latest();
        return $query->get();
    }
}
