@extends('layouts.admin')

@section('title', 'Kelola Data Portofolio')

@section('content')
    <div class="page-header">
        <h1>Daftar Portofolio</h1>
        <a href="{{ route('admin.portfolio.create') }}" class="btn btn-gold">+ Tambah Portfolio</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.portfolio.index') }}" method="GET" class="search-form">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul portfolio...">
        <button type="submit" class="btn btn-outline">Cari</button>
        @if ($search !== '')
            <a href="{{ route('admin.portfolio.index') }}" class="btn btn-outline">Reset</a>
        @endif
    </form>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Thumbnail</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Tampil di Home</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($portfolios as $portfolio)
                    @php
                        if (Str::startsWith($portfolio->thumbnail_url, ['http', '/'])) {
                            $thumbnailSrc = $portfolio->thumbnail_url;
                        } else {
                            $thumbnailSrc = asset('storage/' . $portfolio->thumbnail_url);
                        }
                    @endphp
                    <tr>
                        <td><img src="{{ $thumbnailSrc }}" alt="{{ $portfolio->title }}"></td>
                        <td>{{ $portfolio->title }}</td>
                        <td>{{ $portfolio->portfolioCategory->name }}</td>
                        <td>{{ $portfolio->location }}</td>
                        <td>{{ $portfolio->is_featured ? 'Ya' : '-' }}</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.portfolio.edit', $portfolio) }}" class="btn btn-outline btn-small">Edit</a>
                                <form action="{{ route('admin.portfolio.destroy', $portfolio) }}" method="POST" onsubmit="return confirm('Hapus portfolio ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-small">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-state">
                            @if ($search !== '')
                                Tidak ada portfolio dengan judul "{{ $search }}".
                            @else
                                Belum ada data portfolio.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $portfolios->links() }}
    </div>
@endsection
