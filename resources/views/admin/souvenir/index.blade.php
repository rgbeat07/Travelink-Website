@extends('layouts.admin')

@section('title', 'Kelola Katalog Suvenir')

@section('content')
    <div class="page-header">
        <h1>Daftar Katalog Suvenir</h1>
        <a href="{{ route('admin.souvenir.create') }}" class="btn btn-gold">+ Tambah Suvenir</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.souvenir.index') }}" method="GET" class="search-form">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama suvenir...">
        <button type="submit" class="btn btn-outline">Cari</button>
        @if ($search !== '')
            <a href="{{ route('admin.souvenir.index') }}" class="btn btn-outline">Reset</a>
        @endif
    </form>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>MOQ</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($souvenirs as $souvenir)
                    @php
                        if (Str::startsWith($souvenir->main_photo_url, ['http', '/'])) {
                            $photoSrc = $souvenir->main_photo_url;
                        } else {
                            $photoSrc = asset('storage/' . $souvenir->main_photo_url);
                        }
                    @endphp
                    <tr>
                        <td><img src="{{ $photoSrc }}" alt="{{ $souvenir->title }}"></td>
                        <td class="max-w-xs truncate">{{ $souvenir->title }}</td>
                        <td>{{ $souvenir->souvenirCategory->name }}</td>
                        <td>{{ $souvenir->moq }} Pcs</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.souvenir.edit', $souvenir) }}" class="btn btn-outline btn-small">Edit</a>
                                <form action="{{ route('admin.souvenir.destroy', $souvenir) }}" method="POST" onsubmit="return confirm('Hapus suvenir ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-small">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-state">
                            @if ($search !== '')
                                Tidak ada suvenir dengan nama "{{ $search }}".
                            @else
                                Belum ada data suvenir.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $souvenirs->links() }}
    </div>
@endsection
