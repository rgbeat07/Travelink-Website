@extends('layouts.admin')

@section('title', 'Tambah Portfolio')

@section('content')
    <div class="page-header">
        <h1>Tambah Portfolio</h1>
    </div>

    <div class="card">
        <form action="{{ route('admin.portfolio.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @include('admin.portfolio.form')

            <div class="form-actions">
                <button type="submit" class="btn btn-gold">Simpan</button>
                <a href="{{ route('admin.portfolio.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection
