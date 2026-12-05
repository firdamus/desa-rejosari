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

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $query = Pelapak::withCount('products')->latest();

        if ($q !== '') {
            $query->where(function ($sub) use ($q): void {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('address', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");
            });
        }

        $pelapaks = $query->paginate(10)->withQueryString();

        return view('backend.pelapak.index', compact('pelapaks', 'q'));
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

        $normalizedPhone = $this->normalizeWhatsappNumber($validated['phone']);
        if (strlen($normalizedPhone) < 10) {
            return back()->withInput()->withErrors(['phone' => 'Nomor WhatsApp harus berisi minimal 10 digit angka yang valid (contoh: 081234567890 atau 6281234567890).']);
        }

        Pelapak::create([
            'slug' => Str::slug($validated['name']).'-'.Str::lower(Str::random(4)),
            'name' => $validated['name'],
            'phone' => $normalizedPhone,
            'address' => $validated['address'],
            'avatar' => $this->resolveImage($request, 'avatar_file', 'avatar', '/images/avatars/pelapak-1.svg'),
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

        $normalizedPhone = $this->normalizeWhatsappNumber($validated['phone']);
        if (strlen($normalizedPhone) < 10) {
            return back()->withInput()->withErrors(['phone' => 'Nomor WhatsApp harus berisi minimal 10 digit angka yang valid (contoh: 081234567890 atau 6281234567890).']);
        }

        $pelapak->update([
            'name' => $validated['name'],
            'phone' => $normalizedPhone,
            'address' => $validated['address'],
            'avatar' => $this->resolveImage($request, 'avatar_file', 'avatar', $pelapak->avatar, $pelapak->avatar),
        ]);

        return redirect()->route('admin.pelapak.index')->with('success', 'Pelapak UMKM berhasil diperbarui.');
    }

    public function destroy(Pelapak $pelapak): RedirectResponse
    {
        foreach ($pelapak->products as $product) {
            $this->deleteUploadedImage($product->image);
        }
        $this->deleteUploadedImage($pelapak->avatar);
        $pelapak->delete();

        return redirect()->route('admin.pelapak.index')->with('success', 'Pelapak UMKM beserta produknya berhasil dihapus.');
    }
}
