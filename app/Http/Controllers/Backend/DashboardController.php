<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Apbdes;
use App\Models\Banner;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Kegiatan;
use App\Models\Newsletter;
use App\Models\Pejabat;
use App\Models\Pelapak;
use App\Models\Product;
use App\Models\SaranMasukan;
use App\Models\SuratRequest;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'berita' => Berita::count(),
            'banners' => Banner::count(),
            'pejabat' => Pejabat::count(),
            'kegiatan' => Kegiatan::count(),
            'galeri' => Galeri::count(),
            'pelapak' => Pelapak::count(),
            'products' => Product::count(),
            'saran' => SaranMasukan::count(),
            'newsletter' => Newsletter::count(),
            'surat' => SuratRequest::count(),
            'surat_pending' => SuratRequest::whereIn('status', ['Diajukan', 'Diproses'])->count(),
            'apbdes' => Apbdes::count(),
            'total_views' => (int) Berita::sum('views'),
        ];

        $recentSarans = SaranMasukan::latest()->take(5)->get();
        $recentBeritas = Berita::latest()->take(5)->get();
        $recentSurats = SuratRequest::latest()->take(5)->get();

        return view('backend.dashboard', compact('stats', 'recentSarans', 'recentBeritas', 'recentSurats'));
    }
}
