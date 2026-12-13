<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'description',
        'price',
        'quantity',
        'author_id',
        'category_id',
        'cover_path'
    ];

    public function borrowItems()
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
                $subQuery->where('title', 'LIKE', "%{$wordSearch}%")->orWhereHas('category', fn($q) => $q->where('name', 'LIKE', "%{$wordSearch}%"));
            });
        }

        if ($category_id) {
            $query->where('category_id', $category_id);
        }
        // مع كل كتاب برجع بيانات المولف و التصنيف     
        $query->with(['author', 'category']);
        $query->latest();
        // ورتبهم من الأحدث للأقدم (12 كتاب بالصفحة).
        return  $query->paginate(12)->withQueryString();
    }
}

/*

// 1. FROM books
// نقطة البداية: بيفتح جدول الكتب وبيسلّم صفوفه للفلترة.

// 2. WHERE category_id = 1
// بيفلتر على القسم المطلوب، والناجحين بس بيسلّمهم للقوسين.

// 3. AND ( title LIKE '%Clean%'
// بيفحص عنوان الكتاب؛ اللي بيطابق بينجح، والباقي بيتسلّم للشرط اللي بعده.

// 4. OR EXISTS (categories: id = book.category_id AND name LIKE '%Clean%') )
// للي ما طابق عنوانه: بيفحص اسم تصنيفه عبر العلاقة، والناجحين بيتسلّموا للترتيب.

// 5. ORDER BY created_at DESC
// بيرتّب الكتب اللي صفيت من الأحدث للأقدم، وبيسلّمها للتقسيم.

// 6. LIMIT 12 OFFSET 0
// بيقصّ 12 كتاب للصفحة المطلوبة، وبيسلّمهم بالأخير لـ SELECT.

*/
