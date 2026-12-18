@extends('berita.layout')

@section('title', isset($tag) ? 'Tag: '.$tag->name : 'Berita Komunitas')

@section('content')
    <main class="news-page">
        <div class="news-page-inner">
            <p class="news-kicker">{{ isset($tag) ? 'Berita berdasarkan tag' : 'Cerita komunitas' }}</p>
            <h1>{{ isset($tag) ? $tag->name : 'Berita terbaru' }}</h1>
            <p class="news-lede">{{ isset($tag) ? 'Berita komunitas dengan tag “'.$tag->name.'”.' : 'Kabar, kegiatan, dan cerita tentang langkah baik yang dilakukan bersama CILZIE BERSATU.' }}</p>

            <div class="news-archive-grid">
                @forelse ($berita as $item)
                    <article class="archive-card">
                        <a class="archive-image" href="{{ route('berita.show', $item->slug) }}" aria-label="Baca {{ $item->judul }}">
                            @if ($item->gambar)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->gambar) }}" alt="Foto berita: {{ $item->judul }}">
                            @else
                                <div class="archive-image-placeholder" aria-hidden="true"></div>
                            @endif
                        </a>
                        <div class="archive-card-content">
                            @php($categoryName = $item->category?->name ?: $item->kategori)
                            @if ($categoryName)<p class="archive-category">{{ $categoryName }}</p>@endif
                            <div class="archive-meta"><time datetime="{{ $item->published_at->toAtomString() }}">{{ $item->published_at->format('d/m/Y') }}</time><span>•</span><span>{{ $item->user?->name ?? 'CILZIE' }}</span></div>
                            @if ($item->tags->isNotEmpty())
                                <div class="news-tag-list" aria-label="Tag berita">
                                    @foreach ($item->tags as $tag)
                                        <a class="news-tag" href="{{ route('tag.show', $tag->slug) }}">{{ $tag->name }}</a>
                                    @endforeach
                                </div>
                            @endif
                            <h2><a href="{{ route('berita.show', $item->slug) }}">{{ $item->judul }}</a></h2>
                            <p>{{ $item->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags($item->isi), 150) }}</p>
                            <a class="read-link" href="{{ route('berita.show', $item->slug) }}">Baca selengkapnya →</a>
                        </div>
                    </article>
                @empty
                    <p class="news-empty">{{ isset($tag) ? 'Belum ada berita terbit dengan tag “'.$tag->name.'”.' : 'Belum ada berita yang dipublikasikan.' }}</p>
                @endforelse
            </div>

            @if ($berita->hasPages())
                <div class="news-pagination">{{ $berita->links() }}</div>
            @endif
        </div>
    </main>
@endsection
