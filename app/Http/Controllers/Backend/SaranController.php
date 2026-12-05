<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\SaranMasukan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SaranController extends Controller
{
    public function index(): View
    {
        $sarans = SaranMasukan::latest()->paginate(15);

        return view('backend.saran.index', compact('sarans'));
    }

    public function updateStatus(Request $request, SaranMasukan $saran): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Diterima,Diproses,Selesai'],
        ]);

        $saran->update(['status' => $validated['status']]);

        return back()->with('success', 'Status saran/pengaduan berhasil diperbarui.');
    }

    public function destroy(SaranMasukan $saran): RedirectResponse
    {
        $saran->delete();

        return back()->with('success', 'Data saran berhasil dihapus.');
    }
}
