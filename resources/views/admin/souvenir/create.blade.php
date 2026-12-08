@extends('layouts.admin')

@section('title', 'Tambah Suvenir')

@section('content')
    <div class="page-header">
        <h1>Tambah Suvenir</h1>
    </div>

    <div class="card">
        <form action="{{ route('admin.souvenir.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @include('admin.souvenir.form')

            <div class="form-actions">
                <button type="submit" class="btn btn-gold">Simpan</button>
                <a href="{{ route('admin.souvenir.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection
