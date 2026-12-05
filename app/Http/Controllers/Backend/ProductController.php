<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Pelapak;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    use HandlesImageUpload;

    public function index(): View
    {
        $products = Product::with('pelapak')->latest()->paginate(12);

        return view('backend.produk.index', compact('products'));
    }

    public function create(): View
    {
        $pelapaks = Pelapak::orderBy('name')->get();

        return view('backend.produk.form', ['product' => new Product(), 'pelapaks' => $pelapaks]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pelapak_id' => ['required', 'exists:pelapaks,id'],
            'name' => ['required', 'string', 'max:200'],
            'price' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:50'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        Product::create([
            'slug' => Str::slug($validated['name']).'-'.Str::lower(Str::random(4)),
            'pelapak_id' => $validated['pelapak_id'],
            'name' => $validated['name'],
            'price' => $validated['price'],
            'unit' => $validated['unit'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'is_available' => $request->boolean('is_available'),
            'image' => $this->resolveImage($request, 'image_file', 'image', '/images/lapak.jpg'),
        ]);

        return redirect()->route('admin.produk.index')->with('success', 'Produk Lapak Desa berhasil ditambahkan.');
    }

    public function edit(Product $produk): View
    {
        $pelapaks = Pelapak::orderBy('name')->get();

        return view('backend.produk.form', ['product' => $produk, 'pelapaks' => $pelapaks]);
    }

    public function update(Request $request, Product $produk): RedirectResponse
    {
        $validated = $request->validate([
            'pelapak_id' => ['required', 'exists:pelapaks,id'],
            'name' => ['required', 'string', 'max:200'],
            'price' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:50'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $produk->update([
            'pelapak_id' => $validated['pelapak_id'],
            'name' => $validated['name'],
            'price' => $validated['price'],
            'unit' => $validated['unit'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'is_available' => $request->boolean('is_available'),
            'image' => $this->resolveImage($request, 'image_file', 'image', $produk->image),
        ]);

        return redirect()->route('admin.produk.index')->with('success', 'Produk Lapak Desa berhasil diperbarui.');
    }

    public function destroy(Product $produk): RedirectResponse
    {
        $produk->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}
