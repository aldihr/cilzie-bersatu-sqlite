@extends('admin.layout')

@section('title', 'Edit Tag')

@section('content')
    <div class="page-heading"><div><h1>Edit tag</h1><p>Perbarui nama atau slug tag.</p></div></div>
    <form class="panel form-panel" method="POST" action="{{ route('admin.tags.update', $tag) }}">
        @csrf
        @method('PUT')
        @include('admin.tags._form')
        <div class="form-actions">
            <button class="button" type="submit">Simpan perubahan</button>
            <a class="button button-outline" href="{{ route('admin.tags.index') }}">Batal</a>
        </div>
    </form>
@endsection
