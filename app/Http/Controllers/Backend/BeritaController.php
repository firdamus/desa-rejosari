<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BeritaController extends Controller
{
    use HandlesImageUpload;

    public function index(): View
    {
        $beritas = Berita::latest()->paginate(10);

        return view('backend.berita.index', compact('beritas'));
    }

    public function create(): View
    {
        return view('backend.berita.form', ['berita' => new Berita()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'content' => ['required', 'string'],
            'category' => ['required', 'string', 'max:100'],
            'author' => ['required', 'string', 'max:100'],
            'published_date' => ['required', 'string', 'max:100'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        Berita::create([
            'slug' => Str::slug($validated['title']).'-'.Str::lower(Str::random(4)),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'content' => $validated['content'],
            'category' => $validated['category'],
            'author' => $validated['author'],
            'published_date' => $validated['published_date'],
            'image' => $this->resolveImage($request),
            'views' => 0,
        ]);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(Berita $berita): View
    {
        return view('backend.berita.form', compact('berita'));
    }

    public function update(Request $request, Berita $berita): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'content' => ['required', 'string'],
            'category' => ['required', 'string', 'max:100'],
            'author' => ['required', 'string', 'max:100'],
            'published_date' => ['required', 'string', 'max:100'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $berita->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'content' => $validated['content'],
            'category' => $validated['category'],
            'author' => $validated['author'],
            'published_date' => $validated['published_date'],
            'image' => $this->resolveImage($request, 'image_file', 'image', $berita->image),
        ]);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $berita): RedirectResponse
    {
        $berita->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus.');
    }
}
