@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Dashboard Admin</h1>
            <p>Ringkasan pengelolaan berita CILZIE BERSATU.</p>
        </div>
        <a class="button" href="{{ route('admin.berita.create') }}">+ Tulis berita</a>
    </div>

    <section class="stats" aria-label="Ringkasan berita">
        <div class="stat"><span>Total berita</span><strong>{{ $totalBerita }}</strong></div>
        <div class="stat"><span>Draft</span><strong>{{ $draftBerita }}</strong></div>
        <div class="stat"><span>Terbit</span><strong>{{ $publishedBerita }}</strong></div>
    </section>

    <section class="panel">
        <div class="page-heading" style="padding:20px 20px 0;margin-bottom:8px">
            <div><h2>Berita terbaru</h2></div>
            <a class="button button-outline button-small" href="{{ route('admin.berita.index') }}">Semua berita</a>
        </div>
        @if ($beritaTerbaru->isEmpty())
            <div class="empty" style="margin:16px">Belum ada berita. Mulai dengan membuat berita pertama.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Judul</th><th>Status</th><th>Penulis</th><th>Terakhir diubah</th><th></th></tr></thead>
                    <tbody>
                    @foreach ($beritaTerbaru as $item)
                        <tr>
                            <td class="table-title">{{ $item->judul }}</td>
                            <td><span class="badge {{ $item->status === 'draft' ? 'badge-draft' : '' }}">{{ $item->status === 'published' ? 'Terbit' : 'Draft' }}</span></td>
                            <td>{{ $item->user?->name ?? '—' }}</td>
                            <td class="muted">{{ $item->updated_at->format('d M Y, H:i') }}</td>
                            <td><a class="button button-outline button-small" href="{{ route('admin.berita.edit', $item) }}">Edit</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
