@extends('admin.layout')

@section('title', 'Kategori Berita')

@section('content')
    <div class="page-heading">
        <div><h1>Kategori berita</h1><p>Kelola kategori untuk mengelompokkan berita CILZIE.</p></div>
        <a class="button" href="{{ route('admin.categories.create') }}">+ Tambah kategori</a>
    </div>

    <section class="panel" aria-label="Daftar kategori">
        @if ($categories->isEmpty())
            <div class="empty" style="margin:18px">Belum ada kategori. Tambahkan kategori pertama.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Nama</th><th>Slug</th><th>Jumlah berita</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td class="table-title">{{ $category->name }}</td>
                            <td class="muted">{{ $category->slug }}</td>
                            <td>{{ $category->berita_count }}</td>
                            <td>
                                <div class="actions">
                                    <a class="button button-outline button-small" href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini? Berita terkait akan tetap tersimpan tanpa relasi kategori.');">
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
    <div class="pagination">{{ $categories->links() }}</div>
@endsection
