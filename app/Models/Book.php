<?php

namespace App\Models;

use GuzzleHttp\Psr7\Query;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Book extends Model
{
    protected $fillable = [
        'title',
        'description',
        'price',
        'quantity',
        'author_id',
        'category_id',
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

    static  public function search(?string $wordSearch = null)
    {

        $query = self::query();
        if ($wordSearch) {
            $query->where('title', 'LIKE', "%{$wordSearch}%");
        }
        $query->with(['author', 'category']);
        $query->latest();
        return  $query->paginate(12)->withQueryString();
    }
}


/*


[1. Route (routes/api.php)]
    |  يستقبل الرابط: GET /api/books?search=clean
    |  يوجه الطلب إلى Controller (دالة index)
    v
[2. Controller (BookController@index)]
    |  ├── Authorize  : التحقق من الصلاحيات (إذا لزم)
    |  ├── Validate   : فحص المدخلات (منع قيم سالبة أو غير منطقية)
    |  ├── filled()   : التأكد إنو حقل البحث مو فاضي
    |  └── input()    : سحب كلمة البحث وتمريرها للاستعلام
    v
[3. Model / Query Builder (Book)]
    |  1. query()     : فتح الاستعلام
    |  2. where(LIKE) : البحث الجزئي عن الكلمة (و orWhere إذا لزم)
    |  3. with()      : جلب العلاقات (المؤلف، التصنيف)
    |  4. orderBy()   : ترتيب النتائج
    |  5. paginate()  : تنفيذ الاستعلام فعلياً وتقسيم النواتج لصفحات
    v
[4. Controller (Response)]
    |  return response()->json($books)
    v
[5. Flutter]
       استلام الـ JSON وعرض النتائج للمستخدم


*/
