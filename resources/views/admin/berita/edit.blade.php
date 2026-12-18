@extends('admin.layout')

@section('title', 'Edit Berita')

@section('content')
    <div class="page-heading"><div><h1>Edit berita</h1><p>Perbarui konten dan status publikasi.</p></div></div>
    <form class="panel form-panel" method="POST" action="{{ route('admin.berita.update', $berita) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.berita._form')
        <div class="form-actions">
            <button class="button" type="submit">Simpan perubahan</button>
            <a class="button button-outline" href="{{ route('admin.berita.index') }}">Batal</a>
        </div>
    </form>
@endsection
