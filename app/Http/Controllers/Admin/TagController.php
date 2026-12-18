<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TagController extends Controller
{
    public function index(): View
    {
        return view('admin.tags.index', [
            'tags' => Tag::withCount('berita')->orderBy('name')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.tags.create', ['tag' => new Tag()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = filled($data['slug'] ?? null)
            ? $data['slug']
            : $this->uniqueSlug($data['name']);

        Tag::create($data);

        return redirect()->route('admin.tags.index')->with('status', 'Tag berhasil ditambahkan.');
    }

    public function edit(Tag $tag): View
    {
        return view('admin.tags.edit', compact('tag'));
    }

    public function update(Request $request, Tag $tag): RedirectResponse
    {
        $data = $this->validatedData($request, $tag);
        $data['slug'] = filled($data['slug'] ?? null)
            ? $data['slug']
            : $this->uniqueSlug($data['name'], $tag);

        $tag->update($data);

        return redirect()->route('admin.tags.index')->with('status', 'Tag berhasil diperbarui.');
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        $assignedNews = $tag->berita()->count();
        $tag->delete();

        $message = $assignedNews > 0
            ? 'Tag dihapus. Berita tetap tersimpan dan relasi tag terkait dilepas.'
            : 'Tag berhasil dihapus.';

        return redirect()->route('admin.tags.index')->with('status', $message);
    }

    /**
     * @return array{name: string, slug: ?string}
     */
    private function validatedData(Request $request, ?Tag $tag = null): array
    {
        $uniqueName = Rule::unique('tags', 'name');
        $uniqueSlug = Rule::unique('tags', 'slug');

        if ($tag) {
            $uniqueName->ignore($tag->getKey());
            $uniqueSlug->ignore($tag->getKey());
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255', $uniqueName],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', $uniqueSlug],
        ]);
    }

    private function uniqueSlug(string $name, ?Tag $existing = null): string
    {
        $base = Str::slug($name) ?: 'tag';
        $slug = $base;
        $suffix = 2;

        while (Tag::query()
            ->where('slug', $slug)
            ->when($existing, fn ($query) => $query->where('id', '!=', $existing->getKey()))
            ->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
