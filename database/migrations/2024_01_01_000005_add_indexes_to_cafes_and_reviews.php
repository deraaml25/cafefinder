<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * NFR-P04: Optimasi query database dengan indeks
     * Menambahkan index pada kolom yang sering digunakan untuk filter, sort, dan join.
     */
    public function up(): void
    {
        Schema::table('cafes', function (Blueprint $table) {
            $table->index('status');
            $table->index('city');
            $table->index('average_rating');
            $table->index('review_count');
            $table->index('price_range');
            $table->index('created_at');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->index('status');
            $table->index('rating');
            $table->index('created_at');
            $table->index(['cafe_id', 'status']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::table('cafes', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['city']);
            $table->dropIndex(['average_rating']);
            $table->dropIndex(['review_count']);
            $table->dropIndex(['price_range']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['rating']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['cafe_id', 'status']);
            $table->dropIndex(['user_id', 'created_at']);
        });
    }
};
