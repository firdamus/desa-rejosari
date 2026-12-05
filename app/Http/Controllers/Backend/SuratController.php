<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Pejabat;
use App\Models\SuratRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SuratController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $query = SuratRequest::latest();

        if ($q !== '') {
            $query->where(function ($sub) use ($q): void {
                $sub->where('tracking_code', 'like', "%{$q}%")
                    ->orWhere('nama_pemohon', 'like', "%{$q}%")
                    ->orWhere('nik', 'like', "%{$q}%")
                    ->orWhere('jenis_surat', 'like', "%{$q}%");
            });
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        $surats = $query->paginate(12)->withQueryString();

        return view('backend.surat.index', compact('surats', 'q', 'status'));
    }

    public function update(Request $request, SuratRequest $surat): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Diajukan,Diproses,Selesai,Ditolak'],
            'nomor_surat' => ['nullable', 'string', 'max:100'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ]);

        $surat->update($validated);

        return back()->with('success', "Status permohonan surat {$surat->tracking_code} berhasil diperbarui.");
    }

    public function print(SuratRequest $surat): View
    {
        $kades = Pejabat::where('position', 'like', '%Kepala Desa%')->orderBy('sort_order')->first();

        return view('backend.surat.print', compact('surat', 'kades'));
    }

    public function destroy(SuratRequest $surat): RedirectResponse
    {
        $surat->delete();

        return back()->with('success', 'Permohonan surat berhasil dihapus.');
    }
}
