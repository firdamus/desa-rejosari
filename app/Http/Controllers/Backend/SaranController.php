<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\SaranMasukan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SaranController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $category = (string) $request->query('category', '');

        $query = SaranMasukan::latest();

        if ($q !== '') {
            $query->where(function ($sub) use ($q): void {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('message', 'like', "%{$q}%");
            });
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($category !== '') {
            $query->where('category', $category);
        }

        $sarans = $query->paginate(15)->withQueryString();

        return view('backend.saran.index', compact('sarans', 'q', 'status', 'category'));
    }

    public function updateStatus(Request $request, SaranMasukan $saran): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Diterima,Diproses,Selesai'],
            'response' => ['nullable', 'string', 'max:2000'],
        ]);

        $responseText = trim((string) ($validated['response'] ?? ''));

        $saran->update([
            'status' => $validated['status'],
            'response' => $responseText !== '' ? $responseText : $saran->response,
            'responded_at' => $responseText !== '' ? now() : $saran->responded_at,
        ]);

        return back()->with('success', 'Status dan tanggapan resmi saran/pengaduan berhasil diperbarui.');
    }

    public function destroy(SaranMasukan $saran): RedirectResponse
    {
        $saran->delete();

        return back()->with('success', 'Data saran berhasil dihapus.');
    }
}
