@extends('berita.layout')

@section('title', $berita->judul)

@section('content')
    <main class="news-page">
        <article class="news-page-inner article-shell">
            <a class="article-back" href="{{ route('berita.index') }}">← Kembali ke berita</a>
            @php($categoryName = $berita->category?->name ?: $berita->kategori)
            @if ($categoryName)<p class="news-kicker">{{ $categoryName }}</p>@endif
            <h1>{{ $berita->judul }}</h1>
            <div class="article-meta">
                <time datetime="{{ $berita->published_at->toAtomString() }}">{{ $berita->published_at->format('d F Y, H:i') }}</time>
                <span>•</span><span>{{ $berita->user?->name ?? 'CILZIE' }}</span>
            </div>
            @if ($berita->tags->isNotEmpty())
                <div class="news-tag-list article-tag-list" aria-label="Tag berita">
                    @foreach ($berita->tags as $tag)
                        <a class="news-tag" href="{{ route('tag.show', $tag->slug) }}">{{ $tag->name }}</a>
                    @endforeach
                </div>
            @endif
            @if ($berita->ringkasan)<p class="article-summary">{{ $berita->ringkasan }}</p>@endif
            @if ($berita->gambar)<img class="article-cover" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($berita->gambar) }}" alt="Foto berita: {{ $berita->judul }}">@endif
            <div class="article-body">{!! nl2br(e($berita->isi)) !!}</div>
        </article>
    </main>
@endsection
