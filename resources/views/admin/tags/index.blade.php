@extends('admin.layout')

@section('title', 'Tag Berita')

@section('content')
    <div class="page-heading">
        <div><h1>Tag berita</h1><p>Kelola tag untuk membantu pembaca menemukan berita terkait.</p></div>
        <a class="button" href="{{ route('admin.tags.create') }}">+ Tambah tag</a>
    </div>

    <section class="panel" aria-label="Daftar tag">
        @if ($tags->isEmpty())
            <div class="empty" style="margin:18px">Belum ada tag. Tambahkan tag pertama.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Nama</th><th>Slug</th><th>Jumlah berita</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @foreach ($tags as $tag)
                        <tr>
                            <td class="table-title">{{ $tag->name }}</td>
                            <td class="muted">{{ $tag->slug }}</td>
                            <td>{{ $tag->berita_count }}</td>
                            <td>
                                <div class="actions">
                                    <a class="button button-outline button-small" href="{{ route('admin.tags.edit', $tag) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.tags.destroy', $tag) }}" onsubmit="return confirm('Hapus tag ini? Relasi tag akan dilepas dari berita terkait.');">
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
    <div class="pagination">{{ $tags->links() }}</div>
@endsection
