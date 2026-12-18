<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class BeritaController extends Controller
{
    public function index(): View
    {
        return view('admin.berita.index', [
            'berita' => Berita::with('user:id,name')->latest()->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('admin.berita.create', [
            'berita' => new Berita(),
            'categories' => Category::query()->orderBy('name')->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $tagIds = $data['tags'] ?? [];
        unset($data['tags']);
        $data = $this->prepareData($data);
        $newImage = $data['gambar'] ?? null;

        try {
            DB::transaction(function () use ($request, $data, $tagIds): void {
                $categoryId = $data['category_id'] ?? null;
                $category = $categoryId ? Category::query()->findOrFail($categoryId) : null;

                $data['category_id'] = $category?->getKey();
                $data['kategori'] = $category?->name;

                $berita = $request->user()->berita()->create($data);
                $berita->tags()->sync($tagIds);
            });
        } catch (Throwable $exception) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $exception;
        }

        return redirect()->route('admin.berita.index')->with('status', 'Berita berhasil disimpan.');
    }

    public function edit(Berita $berita): View
    {
        $berita->load('tags');

        return view('admin.berita.edit', [
            'berita' => $berita,
            'categories' => Category::query()->orderBy('name')->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Berita $berita): RedirectResponse
    {
        $data = $this->validatedData($request, $berita);
        $tagIds = $data['tags'] ?? [];
        unset($data['tags']);
        $data = $this->prepareData($data, $berita);

        $oldImage = $berita->gambar;
        $newImage = $data['gambar'] ?? null;

        try {
            DB::transaction(function () use ($request, $berita, $data, $tagIds): void {
                $categoryInputProvided = array_key_exists('category_id', $data);
                $categoryId = $categoryInputProvided ? ($data['category_id'] ?: null) : $berita->category_id;
                $category = $categoryId ? Category::query()->findOrFail($categoryId) : null;

                $data['category_id'] = $category?->getKey();
                $data['kategori'] = $category?->name
                    ?? (! $categoryInputProvided ? $berita->kategori : null);

                $berita->update($data);
                $berita->tags()->sync($tagIds);
            });
        } catch (Throwable $exception) {
            if ($newImage && $newImage !== $oldImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $exception;
        }

        if ($oldImage && $oldImage !== $berita->gambar) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.berita.index')->with('status', 'Perubahan berita berhasil disimpan.');
    }

    public function destroy(Berita $berita): RedirectResponse
    {
        $image = $berita->gambar;
        $berita->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()->route('admin.berita.index')->with('status', 'Berita berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?Berita $berita = null): array
    {
        $uniqueSlug = Rule::unique('berita', 'slug');

        if ($berita) {
            $uniqueSlug->ignore($berita->getKey());
        }

        return $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', $uniqueSlug],
            'ringkasan' => ['nullable', 'string', 'max:2000'],
            'isi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')],
            'tags' => ['sometimes', 'array'],
            'tags.*' => ['required', 'integer', 'distinct', Rule::exists('tags', 'id')],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function prepareData(array $data, ?Berita $existing = null): array
    {
        $image = $data['gambar'] ?? null;
        unset($data['gambar']);

        $data['slug'] = $this->uniqueSlug(($data['slug'] ?? null) ?: $data['judul'], $existing);
        $data['published_at'] = $data['status'] === 'published'
            ? ($data['published_at'] ?? $existing?->published_at ?? now())
            : null;

        if ($image) {
            $data['gambar'] = $image->store('berita', 'public');
        }

        return $data;
    }

    private function uniqueSlug(string $source, ?Berita $existing = null): string
    {
        $base = Str::slug($source) ?: 'berita';
        $slug = $base;
        $suffix = 2;

        while (Berita::query()
            ->where('slug', $slug)
            ->when($existing, fn ($query) => $query->where('id', '!=', $existing->getKey()))
            ->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
