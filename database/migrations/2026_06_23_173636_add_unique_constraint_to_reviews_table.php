<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambahkan unique constraint untuk mencegah satu user review cafe yang sama lebih dari sekali
     */
    public function up(): void
    {
        // Hapus duplikat reviews jika ada (simpan yang paling lama)
        DB::statement('
            DELETE FROM reviews
            WHERE id NOT IN (
                SELECT id FROM (
                    SELECT MIN(id) as id
                    FROM reviews
                    GROUP BY cafe_id, user_id
                ) AS temp
            )
        ');

        Schema::table('reviews', function (Blueprint $table) {
            $table->unique(['cafe_id', 'user_id'], 'reviews_cafe_user_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropUnique('reviews_cafe_user_unique');
        });
    }
};
