@extends('admin.layout')

@section('title', 'Tambah Berita')

@section('content')
    <div class="page-heading"><div><h1>Tulis berita</h1><p>Buat berita baru untuk komunitas.</p></div></div>
    <form class="panel form-panel" method="POST" action="{{ route('admin.berita.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.berita._form')
        <div class="form-actions">
            <button class="button" type="submit">Simpan berita</button>
            <a class="button button-outline" href="{{ route('admin.berita.index') }}">Batal</a>
        </div>
    </form>
@endsection
