<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // categories.id 是 unsigned BIGINT；topics.category_id 原先是 unsigned INT。
        DB::statement('ALTER TABLE topics MODIFY category_id BIGINT UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE replies MODIFY topic_id INT UNSIGNED NOT NULL, MODIFY user_id BIGINT UNSIGNED NOT NULL');

        Schema::table('topics', function (Blueprint $table) {
            $table->foreign('user_id', 'topics_user_id_foreign')
                ->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('category_id', 'topics_category_id_foreign')
                ->references('id')->on('categories')->restrictOnDelete();
        });

        Schema::table('replies', function (Blueprint $table) {
            $table->foreign('topic_id', 'replies_topic_id_foreign')
                ->references('id')->on('topics')->cascadeOnDelete();
            $table->foreign('user_id', 'replies_user_id_foreign')
                ->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down()
    {
        Schema::table('replies', function (Blueprint $table) {
            $table->dropForeign('replies_topic_id_foreign');
            $table->dropForeign('replies_user_id_foreign');
        });

        Schema::table('topics', function (Blueprint $table) {
            $table->dropForeign('topics_user_id_foreign');
            $table->dropForeign('topics_category_id_foreign');
        });

        DB::statement('ALTER TABLE replies MODIFY topic_id INT UNSIGNED NOT NULL DEFAULT 0, MODIFY user_id BIGINT UNSIGNED NOT NULL DEFAULT 0');
        DB::statement('ALTER TABLE topics MODIFY category_id INT UNSIGNED NOT NULL');
    }
};
