@if ($errors->any())
    <div class="alert alert-error">
        Data belum bisa disimpan, cek lagi isian yang ditandai merah.
    </div>
@endif

<div class="form-group">
    <label for="souvenir_category_id">Kategori</label>
    <select id="souvenir_category_id" name="souvenir_category_id">
        <option value="">-- Pilih kategori --</option>
        @foreach ($souvenirCategories as $category)
            <option value="{{ $category->id }}" @selected(old('souvenir_category_id', $souvenir->souvenir_category_id ?? '') == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('souvenir_category_id')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="title">Nama Suvenir</label>
    <input type="text" id="title" name="title" value="{{ old('title', $souvenir->title ?? '') }}" placeholder="Contoh: Totebag" maxlength="255">
    @error('title')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="moq">Minimal Pemesanan (MOQ)</label>
    <input type="number" id="moq" name="moq" min="1" value="{{ old('moq', $souvenir->moq ?? 10) }}">
    <p class="form-hint">Jumlah dalam Pcs.</p>
    @error('moq')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description" rows="4" placeholder="Jelaskan suvenir ini secara singkat." maxlength="5000">{{ old('description', $souvenir->description ?? '') }}</textarea>
    @error('description')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="specification">Spesifikasi</label>
    <textarea id="specification" name="specification" rows="4" placeholder="design: sablon custom&#10;warna: custom" maxlength="500">{{ old('specification', $souvenir->specification ?? '') }}</textarea>
    <p class="form-hint">Satu poin per baris, nanti tampil sebagai daftar di halaman katalog.</p>
    @error('specification')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="main_photo_url">Foto</label>
    @isset($souvenir)
        @php
            if (Str::startsWith($souvenir->main_photo_url, ['http', '/'])) {
                $photoSrc = $souvenir->main_photo_url;
            } else {
                $photoSrc = asset('storage/' . $souvenir->main_photo_url);
            }
        @endphp
        <img src="{{ $photoSrc }}" alt="{{ $souvenir->title }}" class="image-preview">
    @endisset
    <input type="file" id="main_photo_url" name="main_photo_url" accept="image/*">
    <p class="form-hint">
        Format jpg, png, atau webp, maksimal 2 MB.
        @isset($souvenir)
            Kosongkan jika tidak ingin mengganti foto.
        @endisset
    </p>
    @error('main_photo_url')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>
