@if ($errors->any())
    <div class="alert alert-error">
        Data belum bisa disimpan, cek lagi isian yang ditandai merah.
    </div>
@endif

<div class="form-group">
    <label for="portfolio_category_id">Kategori</label>
    <select id="portfolio_category_id" name="portfolio_category_id">
        <option value="">-- Pilih kategori --</option>
        @foreach ($portfolioCategories as $category)
            <option value="{{ $category->id }}" @selected(old('portfolio_category_id', $portfolio->portfolio_category_id ?? '') == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('portfolio_category_id')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="title">Judul</label>
    <input type="text" id="title" name="title" value="{{ old('title', $portfolio->title ?? '') }}" placeholder="Contoh: Gathering BPJS Ketenagakerjaan Blitar" maxlength="255">
    @error('title')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="location">Lokasi</label>
    <input type="text" id="location" name="location" value="{{ old('location', $portfolio->location ?? '') }}" placeholder="Contoh: Bromo" maxlength="255">
    @error('location')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="video_url">Link Video</label>
    <input type="url" id="video_url" name="video_url" value="{{ old('video_url', $portfolio->video_url ?? '') }}" placeholder="https://www.instagram.com/reel/... atau https://youtu.be/..." maxlength="255">
    <p class="form-hint">Link reels Instagram atau video YouTube.</p>
    @error('video_url')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="thumbnail_url">Thumbnail</label>
    @isset($portfolio)
        @php
            if (Str::startsWith($portfolio->thumbnail_url, ['http', '/'])) {
                $thumbnailSrc = $portfolio->thumbnail_url;
            } else {
                $thumbnailSrc = asset('storage/' . $portfolio->thumbnail_url);
            }
        @endphp
        <img src="{{ $thumbnailSrc }}" alt="{{ $portfolio->title }}" class="image-preview">
    @endisset
    <input type="file" id="thumbnail_url" name="thumbnail_url" accept="image/*" max="2048">
    <p class="form-hint">
        Format jpg, png, atau webp, maksimal 2 MB.
        @isset($portfolio)
            Kosongkan jika tidak ingin mengganti gambar.
        @endisset
    </p>
    @error('thumbnail_url')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label>
        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $portfolio->is_featured ?? false))>
        Tampilkan di halaman Home
    </label>
</div>
