@extends('admin.layout')

@section('title', 'Tambah Tag')

@section('content')
    <div class="page-heading"><div><h1>Tambah tag</h1><p>Buat tag berita baru.</p></div></div>
    <form class="panel form-panel" method="POST" action="{{ route('admin.tags.store') }}">
        @csrf
        @include('admin.tags._form')
        <div class="form-actions">
            <button class="button" type="submit">Simpan tag</button>
            <a class="button button-outline" href="{{ route('admin.tags.index') }}">Batal</a>
        </div>
    </form>
@endsection
