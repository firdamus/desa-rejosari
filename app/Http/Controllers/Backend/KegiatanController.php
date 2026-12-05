<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KegiatanController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $query = Kegiatan::latest();

        if ($q !== '') {
            $query->where(function ($sub) use ($q): void {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('location', 'like', "%{$q}%")
                    ->orWhere('organizer', 'like', "%{$q}%");
            });
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        $kegiatans = $query->paginate(10)->withQueryString();

        return view('backend.kegiatan.index', compact('kegiatans', 'q', 'status'));
    }

    public function create(): View
    {
        return view('backend.kegiatan.form', ['kegiatan' => new Kegiatan()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'date' => ['required', 'string', 'max:100'],
            'time' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'organizer' => ['required', 'string', 'max:150'],
            'status' => ['required', 'in:Akan Datang,Sedang Berlangsung,Selesai'],
        ]);

        Kegiatan::create($validated);

        return redirect()->route('admin.kegiatan.index')->with('success', 'Agenda kegiatan berhasil ditambahkan.');
    }

    public function edit(Kegiatan $kegiatan): View
    {
        return view('backend.kegiatan.form', compact('kegiatan'));
    }

    public function update(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'date' => ['required', 'string', 'max:100'],
            'time' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'organizer' => ['required', 'string', 'max:150'],
            'status' => ['required', 'in:Akan Datang,Sedang Berlangsung,Selesai'],
        ]);

        $kegiatan->update($validated);

        return redirect()->route('admin.kegiatan.index')->with('success', 'Agenda kegiatan berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan): RedirectResponse
    {
        $kegiatan->delete();

        return redirect()->route('admin.kegiatan.index')->with('success', 'Agenda kegiatan berhasil dihapus.');
    }
}
