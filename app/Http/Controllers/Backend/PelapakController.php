<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Pelapak;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PelapakController extends Controller
{
    use HandlesImageUpload;

    public function index(): View
    {
        $pelapaks = Pelapak::withCount('products')->latest()->paginate(10);

        return view('backend.pelapak.index', compact('pelapaks'));
    }

    public function create(): View
    {
        return view('backend.pelapak.form', ['pelapak' => new Pelapak()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:255'],
            'avatar' => ['nullable', 'string', 'max:500'],
            'avatar_file' => ['nullable', 'image', 'max:4096'],
        ]);

        Pelapak::create([
            'slug' => Str::slug($validated['name']).'-'.Str::lower(Str::random(4)),
            'name' => $validated['name'],
            'phone' => preg_replace('/[^0-9]/', '', $validated['phone']),
            'address' => $validated['address'],
            'avatar' => $this->resolveImage($request, 'avatar_file', 'avatar', '/images/lapak.jpg'),
        ]);

        return redirect()->route('admin.pelapak.index')->with('success', 'Pelapak UMKM berhasil ditambahkan.');
    }

    public function edit(Pelapak $pelapak): View
    {
        return view('backend.pelapak.form', compact('pelapak'));
    }

    public function update(Request $request, Pelapak $pelapak): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:255'],
            'avatar' => ['nullable', 'string', 'max:500'],
            'avatar_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $pelapak->update([
            'name' => $validated['name'],
            'phone' => preg_replace('/[^0-9]/', '', $validated['phone']),
            'address' => $validated['address'],
            'avatar' => $this->resolveImage($request, 'avatar_file', 'avatar', $pelapak->avatar),
        ]);

        return redirect()->route('admin.pelapak.index')->with('success', 'Pelapak UMKM berhasil diperbarui.');
    }

    public function destroy(Pelapak $pelapak): RedirectResponse
    {
        $pelapak->delete();

        return redirect()->route('admin.pelapak.index')->with('success', 'Pelapak UMKM beserta produknya berhasil dihapus.');
    }
}
