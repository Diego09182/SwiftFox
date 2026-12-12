<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $duplicates = DB::table('records')
            ->select('opinion_id', 'user_id', DB::raw('MIN(id) as keep_id'))
            ->groupBy('opinion_id', 'user_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $duplicate) {
            DB::table('records')
                ->where('opinion_id', $duplicate->opinion_id)
                ->where('user_id', $duplicate->user_id)
                ->where('id', '<>', $duplicate->keep_id)
                ->delete();
        }

        Schema::table('records', function (Blueprint $table) {
            $table->unique(['opinion_id', 'user_id'], 'records_opinion_user_unique');
        });
    }

    public function down(): void
    {
        Schema::table('records', function (Blueprint $table) {
            $table->dropUnique('records_opinion_user_unique');
        });
    }
};
