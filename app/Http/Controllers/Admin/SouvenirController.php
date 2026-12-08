<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SouvenirCatalog;
use App\Models\SouvenirCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SouvenirController extends Controller
{
    /**
     * Show the souvenir list, filtered by the search keyword, 10 per page.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search', '');

        $souvenirs = SouvenirCatalog::with('souvenirCategory')
            ->where('title', 'like', '%'.$search.'%')
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.souvenir.index', compact('souvenirs', 'search'));
    }

    /**
     * Show the form for adding a souvenir.
     */
    public function create(): View
    {
        $souvenirCategories = SouvenirCategory::all();

        return view('admin.souvenir.create', compact('souvenirCategories'));
    }

    /**
     * Validate the form, save the uploaded photo, then save the souvenir.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'souvenir_category_id' => 'required|exists:souvenir_categories,id',
            'title' => 'required|string|max:255',
            'moq' => 'required|integer|min:1',
            'description' => 'required|string|max:5000',
            'specification' => 'required|string|max:500',
            'main_photo_url' => 'required|image|max:2048',
        ], [
            'souvenir_category_id.required' => 'Pilih kategori suvenir.',
            'moq.min' => 'Minimal pemesanan paling sedikit 1.',
            'main_photo_url.required' => 'Upload foto suvenir.',
            'main_photo_url.image' => 'Foto harus berupa gambar (jpg, png, webp).',
            'main_photo_url.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $data['main_photo_url'] = $request->file('main_photo_url')->store('souvenir', 'public');

        SouvenirCatalog::create($data);

        return redirect()->route('admin.souvenir.index')->with('success', 'Suvenir berhasil ditambahkan.');
    }

    /**
     * Show the form for editing a souvenir.
     */
    public function edit(SouvenirCatalog $souvenir): View
    {
        $souvenirCategories = SouvenirCategory::all();

        return view('admin.souvenir.edit', compact('souvenir', 'souvenirCategories'));
    }

    /**
     * Validate the form and update the souvenir. A new photo replaces the old uploaded one.
     */
    public function update(Request $request, SouvenirCatalog $souvenir): RedirectResponse
    {
        $data = $request->validate([
            'souvenir_category_id' => 'required|exists:souvenir_categories,id',
            'title' => 'required|string|max:255',
            'moq' => 'required|integer|min:1',
            'description' => 'required|string',
            'specification' => 'required|string',
            'main_photo_url' => 'nullable|image|max:2048',
        ], [
            'souvenir_category_id.required' => 'Pilih kategori suvenir.',
            'moq.min' => 'Minimal pemesanan paling sedikit 1.',
            'main_photo_url.image' => 'Foto harus berupa gambar (jpg, png, webp).',
            'main_photo_url.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $oldPhoto = $souvenir->main_photo_url;

        if ($request->hasFile('main_photo_url')) {
            $data['main_photo_url'] = $request->file('main_photo_url')->store('souvenir', 'public');
        } else {
            unset($data['main_photo_url']);
        }

        $souvenir->update($data);

        if ($request->hasFile('main_photo_url') && ! Str::startsWith($oldPhoto, ['http', '/'])) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()->route('admin.souvenir.index')->with('success', 'Suvenir berhasil diperbarui.');
    }

    /**
     * Delete the souvenir and its uploaded photo file.
     */
    public function destroy(SouvenirCatalog $souvenir): RedirectResponse
    {
        if (! Str::startsWith($souvenir->main_photo_url, ['http', '/'])) {
            Storage::disk('public')->delete($souvenir->main_photo_url);
        }

        $souvenir->delete();

        return redirect()->route('admin.souvenir.index')->with('success', 'Suvenir berhasil dihapus.');
    }
}
