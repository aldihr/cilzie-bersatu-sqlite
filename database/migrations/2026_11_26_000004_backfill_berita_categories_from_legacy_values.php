<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function (): void {
            $legacyCategories = DB::table('berita')
                ->select('kategori')
                ->whereNotNull('kategori')
                ->where('kategori', '<>', '')
                ->distinct()
                ->orderBy('kategori')
                ->get();

            $driver = DB::connection()->getDriverName();

            foreach ($legacyCategories as $legacyCategory) {
                $name = $legacyCategory->kategori;

                $categoryQuery = DB::table('categories');
                $category = ($driver === 'mysql'
                    ? $categoryQuery->whereRaw('BINARY name = BINARY ?', [$name])
                    : $categoryQuery->where('name', $name))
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

                $newsForCategory = fn () => $driver === 'mysql'
                    ? DB::table('berita')->whereRaw('BINARY kategori = BINARY ?', [$name])
                    : DB::table('berita')->where('kategori', $name);

                $newsForCategory()->whereNull('category_id')->update(['category_id' => $categoryId]);

                $legacyCount = $newsForCategory()->count();
                $mappedCount = $newsForCategory()->where('category_id', $categoryId)->count();

                if ($legacyCount !== $mappedCount) {
                    throw new RuntimeException(
                        "Backfill kategori '{$name}' tidak lengkap: {$mappedCount} dari {$legacyCount} berita terpetakan."
                    );
                }
            }

            $unmappedCount = DB::table('berita')
                ->whereNotNull('kategori')
                ->where('kategori', '<>', '')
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
