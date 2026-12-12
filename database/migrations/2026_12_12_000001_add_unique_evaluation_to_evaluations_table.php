<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $duplicates = DB::table('evaluations')
            ->select('post_id', 'user_id', DB::raw('MIN(id) as keep_id'))
            ->groupBy('post_id', 'user_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $duplicate) {
            DB::table('evaluations')
                ->where('post_id', $duplicate->post_id)
                ->where('user_id', $duplicate->user_id)
                ->where('id', '<>', $duplicate->keep_id)
                ->delete();
        }

        Schema::table('evaluations', function (Blueprint $table) {
            $table->unique(['post_id', 'user_id'], 'evaluations_post_user_unique');
        });
    }

    public function down(): void
    {
        Schema::table('evaluations', function (Blueprint $table) {
            $table->dropUnique('evaluations_post_user_unique');
        });
    }
};
