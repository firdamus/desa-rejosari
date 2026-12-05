<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Apbdes;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApbdesController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $tahun = (string) $request->query('tahun', '');
        $kategori = (string) $request->query('kategori', '');

        $years = Apbdes::select('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun');

        $query = Apbdes::orderByDesc('tahun')->orderBy('kategori')->orderBy('sort_order')->orderBy('id');

        if ($q !== '') {
            $query->where(function ($sub) use ($q): void {
                $sub->where('uraian', 'like', "%{$q}%")
                    ->orWhere('keterangan', 'like', "%{$q}%");
            });
        }
        if ($tahun !== '' && ctype_digit($tahun)) {
            $query->where('tahun', (int) $tahun);
        }
        if ($kategori !== '') {
            $query->where('kategori', $kategori);
        }

        $items = $query->paginate(15)->withQueryString();

        return view('backend.apbdes.index', compact('items', 'years', 'q', 'tahun', 'kategori'));
    }

    public function create(): View
    {
        return view('backend.apbdes.form', ['apbdes' => new Apbdes(['tahun' => (int) date('Y'), 'sort_order' => 1])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tahun' => ['required', 'integer', 'between:2020,2040'],
            'kategori' => ['required', 'in:Pendapatan,Belanja,Pembiayaan'],
            'uraian' => ['required', 'string', 'max:200'],
            'anggaran' => ['required', 'integer', 'min:0'],
            'realisasi' => ['required', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Apbdes::create($validated);

        return redirect()->route('admin.apbdes.index')->with('success', 'Pos anggaran APBDes berhasil ditambahkan.');
    }

    public function edit(Apbdes $apbde): View
    {
        return view('backend.apbdes.form', ['apbdes' => $apbde]);
    }

    public function update(Request $request, Apbdes $apbde): RedirectResponse
    {
        $validated = $request->validate([
            'tahun' => ['required', 'integer', 'between:2020,2040'],
            'kategori' => ['required', 'in:Pendapatan,Belanja,Pembiayaan'],
            'uraian' => ['required', 'string', 'max:200'],
            'anggaran' => ['required', 'integer', 'min:0'],
            'realisasi' => ['required', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $apbde->update($validated);

        return redirect()->route('admin.apbdes.index')->with('success', 'Pos anggaran APBDes berhasil diperbarui.');
    }

    public function destroy(Apbdes $apbde): RedirectResponse
    {
        $apbde->delete();

        return redirect()->route('admin.apbdes.index')->with('success', 'Pos anggaran APBDes berhasil dihapus.');
    }
}
