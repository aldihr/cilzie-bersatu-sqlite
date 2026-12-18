@extends('admin.layout')

@section('title', 'Tambah Kategori')

@section('content')
    <div class="page-heading"><div><h1>Tambah kategori</h1><p>Buat kategori berita baru.</p></div></div>
    <form class="panel form-panel" method="POST" action="{{ route('admin.categories.store') }}">
        @csrf
        @include('admin.categories._form')
        <div class="form-actions">
            <button class="button" type="submit">Simpan kategori</button>
            <a class="button button-outline" href="{{ route('admin.categories.index') }}">Batal</a>
        </div>
    </form>
@endsection
