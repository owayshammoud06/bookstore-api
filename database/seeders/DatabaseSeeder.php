<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Borrow;
use App\Models\BorrowItem;
use App\Models\Category;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. المستخدمين (3 ثابتين + 15 عشوائي = 18 مستخدم)
        User::firstOrCreate(
            ['email' => 'baraa@bookstore.com'],
            ['name' => 'Baraa', 'password' => Hash::make('password'), 'phone' => '0991111111', 'is_admin' => true]
        );
        User::firstOrCreate(
            ['email' => 'muhammad@bookstore.com'],
            ['name' => 'Muhammad', 'password' => Hash::make('password'), 'phone' => '0992222222', 'is_admin' => false]
        );
        User::firstOrCreate(
            ['email' => 'mohiuddin@bookstore.com'],
            ['name' => 'Mohiuddin', 'password' => Hash::make('password'), 'phone' => '0993333333', 'is_admin' => false]
        );
        User::factory(15)->create();
        $allUserIds = User::pluck('id')->toArray();

        // 2. التصنيفات (6 تصنيفات ثابتة بنفس الترتيب)
        $categoryNames = ['Software Engineering', 'Databases', 'Algorithms', 'Networks', 'AI & Data', 'Cybersecurity'];
        foreach ($categoryNames as $catName) {
            Category::firstOrCreate(['name' => $catName]);
        }

        // 3. المؤلفين والكتب الحقيقية من ملف books.json
        $jsonPath = database_path('seeders/data/books.json');
        $booksData = json_decode(file_get_contents($jsonPath), true);

        $books = [];
        foreach ($booksData as $item) {
            $author = Author::firstOrCreate([
                'name' => mb_substr($item['author'], 0, 255),
            ]);

            $category = Category::firstOrCreate([
                'name' => $item['category'],
            ]);

            $books[] = Book::firstOrCreate(
                [
                    'title' => mb_substr($item['title'], 0, 255),
                    'author_id' => $author->id,
                ],
                [
                    'description' => $item['description'],
                    'price' => fake()->randomFloat(2, 15, 90),
                    'quantity' => rand(0, 15),
                    'cover_path' => $item['cover_path'] ?? 'books/default.jpg',
                    'category_id' => $category->id,
                ]
            );
        }

        // 4. الاستعارات وتفاصيلها (20 فاتورة × 2-3 كتب = ~50 سطر بـ borrow_items)
        $statuses = ['active', 'returned'];
        $paymentStatuses = ['paid', 'unpaid'];

        for ($i = 0; $i < 20; $i++) {
            $borrowDate = now()->subDays(rand(1, 30));
            $borrow = Borrow::create([
                'user_id' => $allUserIds[array_rand($allUserIds)],
                'borrow_date' => $borrowDate->toDateString(),
                'location' => fake()->city(),
                'payment_info' => 'Cash',
                'payment_status' => $paymentStatuses[array_rand($paymentStatuses)],
                'status' => $statuses[array_rand($statuses)],
            ]);

            $itemsCount = rand(2, 3);
            for ($j = 0; $j < $itemsCount; $j++) {
                $randomBook = $books[array_rand($books)];
                $isReturned = (bool) rand(0, 1);

                BorrowItem::create([
                    'borrow_id' => $borrow->id,
                    'book_id' => $randomBook->id,
                    'price' => $randomBook->price,
                    'due_date' => $borrowDate->copy()->addDays(14)->toDateString(),
                    'return_date' => $isReturned ? $borrowDate->copy()->addDays(rand(2, 20))->toDateString() : null,
                ]);
            }
        }
        $users = User::all();
        foreach ($users as $user) {
            Wallet::updateOrCreate(
                ['user_id' => $user->id],
                ['wallet' => rand(200, 1000)]
            );
        }
    }
}
