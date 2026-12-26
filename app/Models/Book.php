<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'title',
        'description',
        'price',
        'quantity',
        'author_id',
        'category_id',
        'cover_path'
    ];

    public function borrowItems():HasMany
    {
        return $this->hasMany(BorrowItem::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    static  public function search(?string $wordSearch = null, ?int $category_id = null)
    {


        // فتحنا where فيها دالة مجهولة لتجميع شروط البحث بقوسين،
        // ومررنالها $subQuery مع use($wordSearch) لتشوف كلمة البحث.

        // بحثنا عبر $subQuery بعمود title بجدول الكتب،
        // بشرط LIKE مع % من الطرفين ليلاقي الكلمة وين ما كانت.

        // أو عبر orWhereHas فتنا على جدول categories من خلال العلاقة،
        // وبحثنا بعمود name تبع التصنيف بنفس كلمة البحث.


        $query = self::query();
        if ($wordSearch) {

            $query->where(function ($subQuery)  use ($wordSearch) {
                //هاتلي الكتاب إذا كلمة البحث موجودة بعنوان الكتاب، أو موجودة باسم تصنيفه
                $subQuery->where('title', 'LIKE', "%{$wordSearch}%")->orWhereHas('category', fn($q) => $q->where('name', 'LIKE', "%{$wordSearch}%"))
                    ->orWhereHas('author', fn($q) => $q->where('name', 'LIKE', "%{$wordSearch}%"));
            });
        }

        if ($category_id) {
            $query->where('category_id', $category_id);
        }
        // مع كل كتاب برجع بيانات المولف و التصنيف     
        $query->with(['author', 'category']);
        return $query->orderBy('id', 'asc')->paginate(12)->withQueryString();
    }
}
