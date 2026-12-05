<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Pejabat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PejabatController extends Controller
{
    use HandlesImageUpload;

    public function index(): View
    {
        $pejabats = Pejabat::orderBy('sort_order')->orderBy('id')->paginate(12);

        return view('backend.pejabat.index', compact('pejabats'));
    }

    public function create(): View
    {
        return view('backend.pejabat.form', ['pejabat' => new Pejabat()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'position' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:Pimpinan,Kasi / Kaur,Kepala Dusun,Staf'],
            'contact' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:150'],
            'profile' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        Pejabat::create([
            'slug' => Str::slug($validated['name']).'-'.Str::lower(Str::random(4)),
            'name' => $validated['name'],
            'position' => $validated['position'],
            'type' => $validated['type'],
            'contact' => $validated['contact'] ?? '',
            'email' => $validated['email'] ?? null,
            'profile' => $validated['profile'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'image' => $this->resolveImage($request, 'image_file', 'image', 'https://randomuser.me/api/portraits/men/72.jpg'),
        ]);

        return redirect()->route('admin.pejabat.index')->with('success', 'Data pejabat berhasil ditambahkan.');
    }

    public function edit(Pejabat $pejabat): View
    {
        return view('backend.pejabat.form', compact('pejabat'));
    }

    public function update(Request $request, Pejabat $pejabat): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'position' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:Pimpinan,Kasi / Kaur,Kepala Dusun,Staf'],
            'contact' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:150'],
            'profile' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $pejabat->update([
            'name' => $validated['name'],
            'position' => $validated['position'],
            'type' => $validated['type'],
            'contact' => $validated['contact'] ?? '',
            'email' => $validated['email'] ?? null,
            'profile' => $validated['profile'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'image' => $this->resolveImage($request, 'image_file', 'image', $pejabat->image),
        ]);

        return redirect()->route('admin.pejabat.index')->with('success', 'Data pejabat berhasil diperbarui.');
    }

    public function destroy(Pejabat $pejabat): RedirectResponse
    {
        $pejabat->delete();

        return redirect()->route('admin.pejabat.index')->with('success', 'Data pejabat berhasil dihapus.');
    }
}
