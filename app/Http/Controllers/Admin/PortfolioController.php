<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\PortfolioCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PortfolioController extends Controller
{
    /**
     * Show the portfolio list, filtered by the search keyword, 10 per page.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search', '');

        $portfolios = Portfolio::with('portfolioCategory')
            ->where('title', 'like', '%'.$search.'%')
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.portfolio.index', compact('portfolios', 'search'));
    }

    /**
     * Show the form for adding a portfolio.
     */
    public function create(): View
    {
        $portfolioCategories = PortfolioCategory::all();

        return view('admin.portfolio.create', compact('portfolioCategories'));
    }

    /**
     * Validate the form, save the uploaded thumbnail, then save the portfolio.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'portfolio_category_id' => 'required|exists:portfolio_categories,id',
            'title' => 'required|string|max:255',
            'video_url' => 'required|url|max:255',
            'location' => 'required|string|max:255',
            'thumbnail_url' => 'required|image|max:2048',
        ], [
            'portfolio_category_id.required' => 'Pilih kategori portfolio.',
            'thumbnail_url.required' => 'Upload gambar thumbnail.',
            'thumbnail_url.image' => 'Thumbnail harus berupa gambar (jpg, png, webp).',
            'thumbnail_url.max' => 'Ukuran thumbnail maksimal 2 MB.',
        ]);

        $data['thumbnail_url'] = $request->file('thumbnail_url')->store('portfolio', 'public');
        $data['is_featured'] = $request->boolean('is_featured');

        Portfolio::create($data);

        return redirect()->route('admin.portfolio.index')->with('success', 'Portfolio berhasil ditambahkan.');
    }

    /**
     * Show the form for editing a portfolio.
     */
    public function edit(Portfolio $portfolio): View
    {
        $portfolioCategories = PortfolioCategory::all();

        return view('admin.portfolio.edit', compact('portfolio', 'portfolioCategories'));
    }

    /**
     * Validate the form and update the portfolio. A new thumbnail replaces the old uploaded one.
     */
    public function update(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $data = $request->validate([
            'portfolio_category_id' => 'required|exists:portfolio_categories,id',
            'title' => 'required|string|max:255',
            'video_url' => 'required|url|max:255',
            'location' => 'required|string|max:255',
            'thumbnail_url' => 'nullable|image|max:2048',
        ], [
            'portfolio_category_id.required' => 'Pilih kategori portfolio.',
            'thumbnail_url.image' => 'Thumbnail harus berupa gambar (jpg, png, webp).',
            'thumbnail_url.max' => 'Ukuran thumbnail maksimal 2 MB.',
        ]);

        $oldThumbnail = $portfolio->thumbnail_url;

        if ($request->hasFile('thumbnail_url')) {
            $data['thumbnail_url'] = $request->file('thumbnail_url')->store('portfolio', 'public');
        } else {
            unset($data['thumbnail_url']);
        }

        $data['is_featured'] = $request->boolean('is_featured');

        $portfolio->update($data);

        if ($request->hasFile('thumbnail_url') && ! Str::startsWith($oldThumbnail, ['http', '/'])) {
            Storage::disk('public')->delete($oldThumbnail);
        }

        return redirect()->route('admin.portfolio.index')->with('success', 'Portfolio berhasil diperbarui.');
    }

    /**
     * Delete the portfolio and its uploaded thumbnail file.
     */
    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        if (! Str::startsWith($portfolio->thumbnail_url, ['http', '/'])) {
            Storage::disk('public')->delete($portfolio->thumbnail_url);
        }

        $portfolio->delete();

        return redirect()->route('admin.portfolio.index')->with('success', 'Portfolio berhasil dihapus.');
    }
}
