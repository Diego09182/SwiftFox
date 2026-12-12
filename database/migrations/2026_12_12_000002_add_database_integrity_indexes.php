<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('file_evaluations')) {
            $duplicates = DB::table('file_evaluations')
                ->select('file_id', 'user_id', DB::raw('MIN(id) as keep_id'))
                ->groupBy('file_id', 'user_id')
                ->havingRaw('COUNT(*) > 1')
                ->get();

            foreach ($duplicates as $duplicate) {
                DB::table('file_evaluations')
                    ->where('file_id', $duplicate->file_id)
                    ->where('user_id', $duplicate->user_id)
                    ->where('id', '<>', $duplicate->keep_id)
                    ->delete();
            }

            Schema::table('file_evaluations', function (Blueprint $table) {
                $table->unique(['file_id', 'user_id'], 'file_evaluations_file_user_unique');
            });
        }

        Schema::table('posts', function (Blueprint $table) {
            $table->index('category', 'posts_category_index');
            $table->index('user_id', 'posts_user_id_index');
        });

        Schema::table('prize_redemptions', function (Blueprint $table) {
            $table->index('status', 'prize_redemptions_status_index');
            $table->index(['user_id', 'status'], 'prize_redemptions_user_status_index');
        });
    }

    public function down(): void
    {
        Schema::table('file_evaluations', function (Blueprint $table) {
            $table->dropUnique('file_evaluations_file_user_unique');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex('posts_category_index');
            $table->dropIndex('posts_user_id_index');
        });

        Schema::table('prize_redemptions', function (Blueprint $table) {
            $table->dropIndex('prize_redemptions_status_index');
            $table->dropIndex('prize_redemptions_user_status_index');
        });
    }
};
