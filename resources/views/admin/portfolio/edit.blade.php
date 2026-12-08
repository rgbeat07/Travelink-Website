@extends('layouts.admin')

@section('title', 'Edit Portfolio')

@section('content')
    <div class="page-header">
        <h1>Edit Portfolio</h1>
    </div>

    <div class="card">
        <form action="{{ route('admin.portfolio.update', $portfolio) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('admin.portfolio.form')

            <div class="form-actions">
                <button type="submit" class="btn btn-gold">Simpan Perubahan</button>
                <a href="{{ route('admin.portfolio.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection
