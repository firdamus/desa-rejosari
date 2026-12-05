<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    use HandlesImageUpload;

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $query = HeroSlide::orderBy('sort_order')->orderBy('id');

        if ($q !== '') {
            $query->where(function ($sub) use ($q): void {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('tag', 'like', "%{$q}%")
                    ->orWhere('subtitle', 'like', "%{$q}%");
            });
        }

        $slides = $query->paginate(10)->withQueryString();

        return view('backend.hero-slides.index', compact('slides', 'q'));
    }

    public function create(): View
    {
        return view('backend.hero-slides.form', ['slide' => new HeroSlide(['is_active' => true, 'sort_order' => 1])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tag' => ['required', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:150'],
            'subtitle' => ['required', 'string', 'max:500'],
            'link_url' => ['required', 'string', 'max:255'],
            'link_label' => ['required', 'string', 'max:80'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        HeroSlide::create([
            'tag' => strtoupper($validated['tag']),
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'],
            'link_url' => $validated['link_url'],
            'link_label' => $validated['link_label'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
            'image' => $this->resolveImage($request),
        ]);

        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide hero beranda berhasil ditambahkan.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        return view('backend.hero-slides.form', ['slide' => $heroSlide]);
    }

    public function update(Request $request, HeroSlide $heroSlide): RedirectResponse
    {
        $validated = $request->validate([
            'tag' => ['required', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:150'],
            'subtitle' => ['required', 'string', 'max:500'],
            'link_url' => ['required', 'string', 'max:255'],
            'link_label' => ['required', 'string', 'max:80'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $heroSlide->update([
            'tag' => strtoupper($validated['tag']),
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'],
            'link_url' => $validated['link_url'],
            'link_label' => $validated['link_label'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
            'image' => $this->resolveImage($request, 'image_file', 'image', $heroSlide->image, $heroSlide->image),
        ]);

        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide hero beranda berhasil diperbarui.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        $this->deleteUploadedImage($heroSlide->image);
        $heroSlide->delete();

        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide hero beranda berhasil dihapus.');
    }
}
