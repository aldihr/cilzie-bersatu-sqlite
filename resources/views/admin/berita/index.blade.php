@extends('admin.layout')

@section('title', 'Kelola Berita')

@section('content')
    <div class="page-heading">
        <div><h1>Kelola berita</h1><p>Tambah, perbarui, dan atur publikasi berita.</p></div>
        <a class="button" href="{{ route('admin.berita.create') }}">+ Tambah berita</a>
    </div>

    <section class="panel" aria-label="Daftar berita">
        @if ($berita->isEmpty())
            <div class="empty" style="margin:18px">Belum ada berita untuk ditampilkan.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Penulis</th><th>Waktu publikasi</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @foreach ($berita as $item)
                        <tr>
                            <td><div class="table-title">{{ $item->judul }}</div><small class="muted">/{{ $item->slug }}</small></td>
                            <td>{{ $item->kategori ?: '—' }}</td>
                            <td><span class="badge {{ $item->status === 'draft' ? 'badge-draft' : '' }}">{{ $item->status === 'published' ? 'Terbit' : 'Draft' }}</span></td>
                            <td>{{ $item->user?->name ?? '—' }}</td>
                            <td class="muted">{{ $item->published_at?->format('d M Y, H:i') ?? '—' }}</td>
                            <td>
                                <div class="actions">
                                    <a class="button button-outline button-small" href="{{ route('admin.berita.edit', $item) }}">Edit</a>
                                    @if ($item->status === 'published' && $item->published_at?->isPast())
                                        <a class="button button-outline button-small" href="{{ route('berita.show', $item->slug) }}" target="_blank" rel="noopener">Lihat</a>
                                    @endif
                                    <form method="POST" action="{{ route('admin.berita.destroy', $item) }}" onsubmit="return confirm('Hapus berita ini? Tindakan ini tidak dapat dibatalkan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button button-danger button-small" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
    <div class="pagination">{{ $berita->links() }}</div>
@endsection
