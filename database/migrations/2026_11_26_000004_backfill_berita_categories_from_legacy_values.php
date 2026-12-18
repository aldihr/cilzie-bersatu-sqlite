<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function (): void {
            $legacyCategories = DB::select(
                'SELECT DISTINCT kategori, HEX(BINARY kategori) AS binary_value
                 FROM berita
                 WHERE kategori IS NOT NULL AND BINARY kategori <> BINARY ?
                 ORDER BY binary_value',
                [''],
            );

            foreach ($legacyCategories as $legacyCategory) {
                $name = $legacyCategory->kategori;

                $category = DB::table('categories')
                    ->whereRaw('BINARY name = BINARY ?', [$name])
                    ->first();

                if ($category) {
                    $categoryId = $category->id;
                } else {
                    $baseSlug = Str::slug($name) ?: 'kategori';
                    $slug = $baseSlug;
                    $suffix = 2;

                    while (DB::table('categories')->where('slug', $slug)->exists()) {
                        $slug = $baseSlug.'-'.$suffix++;
                    }

                    $now = now();
                    $categoryId = DB::table('categories')->insertGetId([
                        'name' => $name,
                        'slug' => $slug,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }

                DB::table('berita')
                    ->whereRaw('BINARY kategori = BINARY ?', [$name])
                    ->whereNull('category_id')
                    ->update(['category_id' => $categoryId]);

                $legacyCount = DB::table('berita')
                    ->whereRaw('BINARY kategori = BINARY ?', [$name])
                    ->count();
                $mappedCount = DB::table('berita')
                    ->whereRaw('BINARY kategori = BINARY ?', [$name])
                    ->where('category_id', $categoryId)
                    ->count();

                if ($legacyCount !== $mappedCount) {
                    throw new RuntimeException(
                        "Backfill kategori '{$name}' tidak lengkap: {$mappedCount} dari {$legacyCount} berita terpetakan."
                    );
                }
            }

            $unmappedCount = DB::table('berita')
                ->whereNotNull('kategori')
                ->whereRaw('BINARY kategori <> BINARY ?', [''])
                ->whereNull('category_id')
                ->count();

            $orphanedCount = DB::table('berita')
                ->leftJoin('categories', 'categories.id', '=', 'berita.category_id')
                ->whereNotNull('berita.category_id')
                ->whereNull('categories.id')
                ->count();

            if ($unmappedCount > 0 || $orphanedCount > 0) {
                throw new RuntimeException(
                    "Verifikasi backfill gagal: {$unmappedCount} berita belum berkategori dan {$orphanedCount} referensi kategori tidak valid."
                );
            }
        });
    }

    public function down(): void
    {
        // Intentionally retain the mapping data; later schema rollback owns column/table removal.
    }
};
