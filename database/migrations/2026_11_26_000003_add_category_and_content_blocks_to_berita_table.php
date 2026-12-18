<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('berita', function (Blueprint $table) {
            $table->foreignId('category_id')
                ->nullable()
                ->after('kategori')
                ->constrained('categories')
                ->nullOnDelete();
            $table->json('content_blocks')->nullable()->after('isi');
        });
    }

    public function down(): void
    {
        Schema::table('berita', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn(['category_id', 'content_blocks']);
        });
    }
};
