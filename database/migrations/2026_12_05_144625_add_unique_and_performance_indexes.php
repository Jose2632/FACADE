<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->removeDuplicateRows('likes', ['user_id', 'post_id']);
        $this->removeDuplicateRows('followers', ['user_id', 'follower_id']);

        Schema::table('likes', function (Blueprint $table) {
            $table->unique(['user_id', 'post_id']);
        });

        Schema::table('followers', function (Blueprint $table) {
            $table->unique(['user_id', 'follower_id']);
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->index(['user_id', 'created_at']);
        });

        Schema::table('comentarios', function (Blueprint $table) {
            $table->index(['post_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('comentarios', function (Blueprint $table) {
            $table->dropIndex(['post_id', 'created_at']);
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'created_at']);
        });

        Schema::table('followers', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'follower_id']);
        });

        Schema::table('likes', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'post_id']);
        });
    }

    /**
     * Keep the oldest row of every duplicated combination before the unique index is added.
     *
     * @param  array<int, string>  $columns
     */
    private function removeDuplicateRows(string $table, array $columns): void
    {
        $duplicates = DB::table($table)
            ->select($columns)
            ->groupBy($columns)
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $duplicate) {
            $query = DB::table($table);

            foreach ($columns as $column) {
                $query->where($column, $duplicate->{$column});
            }

            $keepId = (clone $query)->min('id');

            (clone $query)->where('id', '!=', $keepId)->delete();
        }
    }
};
