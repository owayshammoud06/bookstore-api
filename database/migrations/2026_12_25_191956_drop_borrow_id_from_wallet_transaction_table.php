<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wallet_transaction', function (Blueprint $table) {
            // إذا كان هناك قيد مفتاح أجنبي (Foreign Key) يجب حذفه أولاً
            $table->dropForeign(['borrow_id']);
            $table->dropColumn('borrow_id');
        });
    }

    public function down(): void
    {
        Schema::table('wallet_transaction', function (Blueprint $table) {
            $table->unsignedBigInteger('borrow_id')->nullable()->after('user_id');
            $table->index('borrow_id');
        });
    }
};
