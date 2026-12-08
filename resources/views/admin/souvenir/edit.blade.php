@extends('layouts.admin')

@section('title', 'Edit Suvenir')

@section('content')
    <div class="page-header">
        <h1>Edit Suvenir</h1>
    </div>

    <div class="card">
        <form action="{{ route('admin.souvenir.update', $souvenir) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('admin.souvenir.form')

            <div class="form-actions">
                <button type="submit" class="btn btn-gold">Simpan Perubahan</button>
                <a href="{{ route('admin.souvenir.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection
