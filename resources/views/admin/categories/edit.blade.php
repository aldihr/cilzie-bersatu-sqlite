@extends('admin.layout')

@section('title', 'Edit Kategori')

@section('content')
    <div class="page-heading"><div><h1>Edit kategori</h1><p>Perbarui nama atau slug kategori.</p></div></div>
    <form class="panel form-panel" method="POST" action="{{ route('admin.categories.update', $category) }}">
        @csrf
        @method('PUT')
        @include('admin.categories._form')
        <div class="form-actions">
            <button class="button" type="submit">Simpan perubahan</button>
            <a class="button button-outline" href="{{ route('admin.categories.index') }}">Batal</a>
        </div>
    </form>
@endsection
