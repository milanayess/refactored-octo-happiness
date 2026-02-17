<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUserIdToReviewsTableNew extends Migration
{
    public function up()
    {
        Schema::table('reviews', function (Blueprint $table) {
            // Добавляем поле user_id после book_id
            $table->foreignId('user_id')->after('book_id')->nullable()->constrained()->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
}