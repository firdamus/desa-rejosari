<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Monografi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MonografiController extends Controller
{
    public function edit(): View
    {
        $kependudukan = Monografi::where('section', 'kependudukan')->first()?->data ?? [];
        $sarana = Monografi::where('section', 'sarana_prasarana')->first()?->data ?? [];

        return view('backend.monografi.edit', compact('kependudukan', 'sarana'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'totalPopulation' => ['required', 'integer', 'min:0'],
            'totalKK' => ['required', 'integer', 'min:0'],
            'maleCount' => ['required', 'integer', 'min:0'],
            'femaleCount' => ['required', 'integer', 'min:0'],
            'areaSize' => ['required', 'string', 'max:100'],
        ]);

        $kep = Monografi::where('section', 'kependudukan')->first();
        if ($kep) {
            $data = $kep->data;
            $data['totalPopulation'] = (int) $validated['totalPopulation'];
            $data['totalKK'] = (int) $validated['totalKK'];
            $data['maleCount'] = (int) $validated['maleCount'];
            $data['femaleCount'] = (int) $validated['femaleCount'];
            $kep->update(['data' => $data]);
        }

        $sarana = Monografi::where('section', 'sarana_prasarana')->first();
        if ($sarana) {
            $data = $sarana->data;
            $data['areaSize'] = $validated['areaSize'];
            $sarana->update(['data' => $data]);
        }

        return back()->with('success', 'Data ringkasan monografi desa berhasil diperbarui.');
    }
}
