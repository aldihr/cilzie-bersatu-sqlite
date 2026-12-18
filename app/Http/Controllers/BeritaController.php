<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Tag;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function home(): View
    {
        return view('welcome', [
            'berita' => Berita::published()->with(['category:id,name,slug', 'tags:id,name,slug', 'user:id,name'])->latest('published_at')->limit(3)->get(),
        ]);
    }

    public function index(): View
    {
        return view('berita.index', [
            'berita' => Berita::published()->with(['category:id,name,slug', 'tags:id,name,slug', 'user:id,name'])->latest('published_at')->paginate(9),
        ]);
    }

    public function tag(string $slug): View
    {
        $tag = Tag::where('slug', $slug)->firstOrFail();
        $berita = Berita::published()
            ->whereHas('tags', fn ($query) => $query->where('tags.id', $tag->getKey()))
            ->with(['category:id,name,slug', 'tags:id,name,slug', 'user:id,name'])
            ->latest('published_at')
            ->paginate(9);

        return view('berita.index', compact('berita', 'tag'));
    }

    public function show(string $slug): View
    {
        $berita = Berita::published()->with(['category:id,name,slug', 'tags:id,name,slug', 'user:id,name'])->where('slug', $slug)->firstOrFail();

        return view('berita.show', compact('berita'));
    }
}
