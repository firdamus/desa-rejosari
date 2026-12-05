<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

use App\Models\Banner;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Kegiatan;
use App\Models\Monografi;
use App\Models\Newsletter;
use App\Models\Pejabat;
use App\Models\Pelapak;
use App\Models\Product;
use App\Models\SaranMasukan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function home(): View
    {
        $heroSlides = [
            [
                'id' => 'slide-1',
                'image' => '/images/kantor-desa-rejosari-baru.jpg',
                'tag' => 'SELAMAT DATANG',
                'title' => 'Kantor Desa Rejosari',
                'subtitle' => 'Pemerintah Desa Rejosari terus berupaya meningkatkan pelayanan dan infrastruktur demi mendukung kesejahteraan warga.',
                'route' => route('berita.index'),
            ],
            [
                'id' => 'slide-2',
                'image' => '/images/tugu-rejosari-mertapah.jpg',
                'tag' => 'IKON DESA',
                'title' => 'Tugu Rejosari Mertapah',
                'subtitle' => 'Penanda identitas dan kebanggaan warga Desa Rejosari, menjadi salah satu titik kumpul favorit di lingkungan desa.',
                'route' => route('tentang.index', 'profil-sejarah'),
            ],
            [
                'id' => 'slide-3',
                'image' => '/images/masjid-darussalam.jpg',
                'tag' => 'KEAGAMAAN',
                'title' => 'Masjid Darussalam',
                'subtitle' => 'Pusat kegiatan keagamaan warga Desa Rejosari, Kecamatan Belitang Jaya, Kabupaten OKU Timur.',
                'route' => route('tentang.index', 'profil-sejarah'),
            ],
        ];

        $recentBerita = Berita::orderByDesc('id')->take(3)->get();
        $agendaItems = Kegiatan::orderByDesc('id')->take(3)->get();
        $banners = Banner::orderByDesc('is_featured')->orderByDesc('id')->take(6)->get();
        $kependudukan = Monografi::where('section', 'kependudukan')->first()?->data ?? [];
        $sarana = Monografi::where('section', 'sarana_prasarana')->first()?->data ?? [];

        return view('frontend.home', compact('heroSlides', 'recentBerita', 'agendaItems', 'banners', 'kependudukan', 'sarana'));
    }

    public function bannerShow(string $slug): View
    {
        $banner = Banner::where('slug', $slug)
            ->when(ctype_digit($slug), fn ($q) => $q->orWhere('id', (int) $slug))
            ->firstOrFail();
        $otherBanners = Banner::where('id', '!=', $banner->id)->orderByDesc('id')->take(3)->get();

        return view('frontend.banner.show', compact('banner', 'otherBanners'));
    }

    public function beritaIndex(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('category', 'Semua');
        $sort = (string) $request->query('sort', 'baru');

        $featuredNews = Berita::orderByDesc('id')->first();
        $allCategories = Berita::select('category')->distinct()->pluck('category');
        $categoryCounts = Berita::selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');
        $totalAllBerita = Berita::count();

        $query = Berita::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($category !== '' && $category !== 'Semua') {
            $query->where('category', $category);
        }

        if ($sort === 'lama') {
            $query->orderBy('id', 'asc');
        } elseif ($sort === 'populer') {
            $query->orderBy('views', 'desc');
        } else {
            $query->orderBy('id', 'desc');
        }

        $beritas = $query->paginate(6)->withQueryString();

        return view('frontend.berita.index', compact(
            'featuredNews',
            'beritas',
            'allCategories',
            'categoryCounts',
            'totalAllBerita',
            'search',
            'category',
            'sort'
        ));
    }

    public function beritaShow(string $slug): View
    {
        $berita = Berita::where('slug', $slug)
            ->when(ctype_digit($slug), fn ($q) => $q->orWhere('id', (int) $slug))
            ->firstOrFail();
        $berita->increment('views');
        $otherNews = Berita::where('id', '!=', $berita->id)->orderByDesc('id')->take(3)->get();

        return view('frontend.berita.show', compact('berita', 'otherNews'));
    }

    public function monografi(string $sub = 'kependudukan'): View
    {
        $validSubs = ['kependudukan', 'sosial-ekonomi', 'prasarana'];
        if (! in_array($sub, $validSubs, true)) {
            $sub = 'kependudukan';
        }

        $kependudukan = Monografi::where('section', 'kependudukan')->first()?->data ?? [];
        $sosialEkonomi = Monografi::where('section', 'sosial_ekonomi')->first()?->data ?? [];
        $saranaPrasarana = Monografi::where('section', 'sarana_prasarana')->first()?->data ?? [];

        return view('frontend.monografi.index', compact('sub', 'kependudukan', 'sosialEkonomi', 'saranaPrasarana'));
    }

    public function tentang(Request $request, string $sub = 'profil-sejarah'): View
    {
        $validSubs = ['profil-sejarah', 'pemerintahan', 'kegiatan', 'galeri', 'saran'];
        if (! in_array($sub, $validSubs, true)) {
            $sub = 'profil-sejarah';
        }

        $pejabats = Pejabat::orderBy('sort_order')->orderBy('id')->get();
        $kegiatans = Kegiatan::orderByDesc('id')->get();

        $galleryFilter = (string) $request->query('kategori', 'All');
        $galeriQuery = Galeri::orderByDesc('id');
        if ($galleryFilter !== 'All' && $galleryFilter !== '') {
            $galeriQuery->where('category', $galleryFilter);
        }
        $galeris = $galeriQuery->get();

        $sarans = SaranMasukan::latest()->get();

        return view('frontend.tentang.index', compact(
            'sub',
            'pejabats',
            'kegiatans',
            'galeris',
            'galleryFilter',
            'sarans'
        ));
    }

    public function pejabatShow(string $slug): View
    {
        $pejabat = Pejabat::where('slug', $slug)
            ->when(ctype_digit($slug), fn ($q) => $q->orWhere('id', (int) $slug))
            ->firstOrFail();
        $otherPejabat = Pejabat::where('id', '!=', $pejabat->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->take(4)
            ->get();

        return view('frontend.tentang.pejabat-show', compact('pejabat', 'otherPejabat'));
    }

    public function galeriShow(string $slug): View
    {
        $item = Galeri::where('slug', $slug)
            ->when(ctype_digit($slug), fn ($q) => $q->orWhere('id', (int) $slug))
            ->firstOrFail();
        $others = Galeri::where('id', '!=', $item->id)->orderByDesc('id')->take(4)->get();

        return view('frontend.tentang.galeri-show', compact('item', 'others'));
    }

    public function lapakIndex(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('category', 'Semua');
        $pelapakSlug = (string) $request->query('pelapak', 'Semua');

        $pelapaks = Pelapak::orderBy('id')->get();
        $categories = Product::select('category')->distinct()->pluck('category');
        $categoryCounts = Product::selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');
        $totalAllProducts = Product::count();

        $query = Product::with('pelapak');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('pelapak', fn ($pq) => $pq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($category !== '' && $category !== 'Semua') {
            $query->where('category', $category);
        }

        $selectedPelapak = null;
        if ($pelapakSlug !== '' && $pelapakSlug !== 'Semua') {
            $selectedPelapak = Pelapak::where('slug', $pelapakSlug)
                ->when(ctype_digit($pelapakSlug), fn ($q) => $q->orWhere('id', (int) $pelapakSlug))
                ->first();
            if ($selectedPelapak) {
                $query->where('pelapak_id', $selectedPelapak->id);
            }
        }

        $products = $query->orderByDesc('id')->paginate(9)->withQueryString();

        return view('frontend.lapak.index', compact(
            'products',
            'pelapaks',
            'categories',
            'categoryCounts',
            'totalAllProducts',
            'search',
            'category',
            'pelapakSlug',
            'selectedPelapak'
        ));
    }

    public function lapakShow(string $slug): View
    {
        $product = Product::with('pelapak')
            ->where('slug', $slug)
            ->when(ctype_digit($slug), fn ($q) => $q->orWhere('id', (int) $slug))
            ->firstOrFail();
        $otherProducts = Product::where('pelapak_id', $product->pelapak_id)
            ->where('id', '!=', $product->id)
            ->orderBy('id')
            ->get();

        return view('frontend.lapak.show', compact('product', 'otherProducts'));
    }

    public function pelapakShow(string $slug): View
    {
        $pelapak = Pelapak::with('products')
            ->where('slug', $slug)
            ->when(ctype_digit($slug), fn ($q) => $q->orWhere('id', (int) $slug))
            ->firstOrFail();

        return view('frontend.lapak.pelapak', compact('pelapak'));
    }

    public function storeSaran(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'category' => ['required', 'in:Aspirasi,Kritik,Saran,Aduan'],
            'message' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        SaranMasukan::create([
            'name' => $validated['name'] ?: 'Warga Desa',
            'email' => $validated['email'],
            'category' => $validated['category'],
            'message' => $validated['message'],
            'status' => 'Diterima',
            'submitted_date' => now()->translatedFormat('d F Y'),
        ]);

        return redirect()
            ->route('tentang.index', 'saran')
            ->with('saran_success', 'Aspirasi Berhasil Terkirim! Terima kasih. Masukan Anda telah tersimpan di database desa.');
    }

    public function storeNewsletter(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
        ]);

        Newsletter::firstOrCreate(['email' => strtolower(trim($validated['email']))]);

        return back()->with('newsletter_success', 'Terima kasih! Email Anda telah terdaftar untuk menerima berita dan pengumuman Desa Rejosari.');
    }
}
