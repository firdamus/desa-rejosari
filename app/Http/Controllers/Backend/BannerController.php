<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BannerController extends Controller
{
    use HandlesImageUpload;

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $tag = (string) $request->query('tag', '');

        $tags = Banner::select('tag')->distinct()->orderBy('tag')->pluck('tag');
        $query = Banner::latest();

        if ($q !== '') {
            $query->where(function ($sub) use ($q): void {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });
        }

        if ($tag !== '') {
            $query->where('tag', $tag);
        }

        $banners = $query->paginate(10)->withQueryString();

        return view('backend.banners.index', compact('banners', 'tags', 'q', 'tag'));
    }

    public function create(): View
    {
        return view('backend.banners.form', ['banner' => new Banner()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'content' => ['nullable', 'string'],
            'release_date' => ['required', 'string', 'max:100'],
            'tag' => ['required', 'string', 'max:50'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        Banner::create([
            'slug' => Str::slug($validated['title']).'-'.Str::lower(Str::random(4)),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'content' => $validated['content'] ?? null,
            'release_date' => $validated['release_date'],
            'tag' => strtoupper($validated['tag']),
            'is_featured' => $request->boolean('is_featured'),
            'image' => $this->resolveImage($request),
        ]);

        return redirect()->route('admin.banners.index')->with('success', 'Info Terkini berhasil ditambahkan.');
    }

    public function edit(Banner $banner): View
    {
        return view('backend.banners.form', compact('banner'));
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'content' => ['nullable', 'string'],
            'release_date' => ['required', 'string', 'max:100'],
            'tag' => ['required', 'string', 'max:50'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $banner->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'content' => $validated['content'] ?? null,
            'release_date' => $validated['release_date'],
            'tag' => strtoupper($validated['tag']),
            'is_featured' => $request->boolean('is_featured'),
            'image' => $this->resolveImage($request, 'image_file', 'image', $banner->image, $banner->image),
        ]);

        return redirect()->route('admin.banners.index')->with('success', 'Info Terkini berhasil diperbarui.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $this->deleteUploadedImage($banner->image);
        $banner->delete();

        return redirect()->route('admin.banners.index')->with('success', 'Info Terkini berhasil dihapus.');
    }
}
