<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Apbdes;
use App\Models\Banner;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\HeroSlide;
use App\Models\Kegiatan;
use App\Models\Monografi;
use App\Models\Newsletter;
use App\Models\Pejabat;
use App\Models\Pelapak;
use App\Models\Product;
use App\Models\SaranMasukan;
use App\Models\SuratRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PortalController extends Controller
{
    public function home(): View
    {
        $heroSlides = HeroSlide::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (HeroSlide $slide): array => [
                'id' => 'slide-'.$slide->id,
                'image' => $slide->image,
                'tag' => $slide->tag,
                'title' => $slide->title,
                'subtitle' => $slide->subtitle,
                'route' => $slide->link_url ?: route('berita.index'),
                'label' => $slide->link_label ?: 'Baca Selengkapnya',
            ])
            ->all();

        if (empty($heroSlides)) {
            $heroSlides = [
                [
                    'id' => 'slide-default',
                    'image' => '/images/kantor-desa-rejosari-baru.jpg',
                    'tag' => 'SELAMAT DATANG',
                    'title' => 'Kantor Desa Rejosari',
                    'subtitle' => 'Pemerintah Desa Rejosari, Kecamatan Belitang Jaya, Kabupaten OKU Timur.',
                    'route' => route('berita.index'),
                    'label' => 'Baca Berita Desa',
                ],
            ];
        }

        $recentBerita = Berita::orderByDesc('id')->take(3)->get();
        $agendaItems = Kegiatan::orderByDesc('id')->take(3)->get();
        $banners = Banner::orderByDesc('is_featured')->orderByDesc('id')->take(6)->get();
        $kependudukan = Monografi::where('section', 'kependudukan')->first()?->data ?? [];
        $sosialEkonomi = Monografi::where('section', 'sosial_ekonomi')->first()?->data ?? [];
        $sarana = Monografi::where('section', 'sarana_prasarana')->first()?->data ?? [];
        $dusunCount = count($sosialEkonomi['dusunDistribution'] ?? []) ?: 6;

        return view('frontend.home', compact(
            'heroSlides',
            'recentBerita',
            'agendaItems',
            'banners',
            'kependudukan',
            'sarana',
            'dusunCount'
        ));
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
        $allCategories = Berita::select('category')->distinct()->orderBy('category')->pluck('category');
        $categoryCounts = Berita::selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');
        $totalAllBerita = Berita::count();

        $showFeatured = $featuredNews && $search === '' && $category === 'Semua' && $sort === 'baru';

        $query = Berita::query();

        if ($showFeatured) {
            $query->where('id', '!=', $featuredNews->id);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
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
            'showFeatured',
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

    public function monografiExport(): StreamedResponse
    {
        $kependudukan = Monografi::where('section', 'kependudukan')->first()?->data ?? [];
        $sosialEkonomi = Monografi::where('section', 'sosial_ekonomi')->first()?->data ?? [];
        $sarana = Monografi::where('section', 'sarana_prasarana')->first()?->data ?? [];

        return response()->streamDownload(function () use ($kependudukan, $sosialEkonomi, $sarana): void {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }
            fputcsv($out, ['Bagian', 'Indikator', 'Nilai', 'Keterangan']);
            fputcsv($out, ['Kependudukan', 'Total Penduduk', $kependudukan['totalPopulation'] ?? 0, 'Jiwa']);
            fputcsv($out, ['Kependudukan', 'Total Kepala Keluarga', $kependudukan['totalKK'] ?? 0, 'KK']);
            fputcsv($out, ['Kependudukan', 'Laki-Laki', $kependudukan['maleCount'] ?? 0, 'Jiwa']);
            fputcsv($out, ['Kependudukan', 'Perempuan', $kependudukan['femaleCount'] ?? 0, 'Jiwa']);
            fputcsv($out, ['Wilayah', 'Luas Wilayah', $sarana['areaSize'] ?? '-', 'Administratif']);

            foreach ($kependudukan['ageGroups'] ?? [] as $row) {
                fputcsv($out, ['Kelompok Usia', $row['name'] ?? '', $row['value'] ?? 0, 'Jiwa']);
            }
            foreach ($kependudukan['religions'] ?? [] as $row) {
                fputcsv($out, ['Agama', $row['name'] ?? '', $row['value'] ?? 0, 'Jiwa']);
            }
            foreach ($sosialEkonomi['dusunDistribution'] ?? [] as $row) {
                fputcsv($out, ['Persebaran Dusun', $row['name'] ?? '', $row['populasi'] ?? 0, ($row['kk'] ?? 0).' KK']);
            }
            foreach ($sosialEkonomi['jobDistribution'] ?? [] as $row) {
                fputcsv($out, ['Pekerjaan', $row['name'] ?? '', $row['value'] ?? 0, 'Orang']);
            }
            foreach ($sosialEkonomi['educationDistribution'] ?? [] as $row) {
                fputcsv($out, ['Pendidikan', $row['name'] ?? '', $row['value'] ?? 0, 'Orang']);
            }
            fclose($out);
        }, 'monografi-desa-rejosari-'.date('Y').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function apbdes(Request $request): View
    {
        $availableYears = Apbdes::select('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun');
        $selectedYear = (int) $request->query('tahun', $availableYears->first() ?? date('Y'));

        $items = Apbdes::where('tahun', $selectedYear)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $pendapatan = $items->where('kategori', 'Pendapatan')->values();
        $belanja = $items->where('kategori', 'Belanja')->values();
        $pembiayaan = $items->where('kategori', 'Pembiayaan')->values();

        $summary = [
            'pendapatan_anggaran' => (int) $pendapatan->sum('anggaran'),
            'pendapatan_realisasi' => (int) $pendapatan->sum('realisasi'),
            'belanja_anggaran' => (int) $belanja->sum('anggaran'),
            'belanja_realisasi' => (int) $belanja->sum('realisasi'),
            'pembiayaan_anggaran' => (int) $pembiayaan->sum('anggaran'),
            'pembiayaan_realisasi' => (int) $pembiayaan->sum('realisasi'),
        ];

        return view('frontend.apbdes.index', compact(
            'availableYears',
            'selectedYear',
            'pendapatan',
            'belanja',
            'pembiayaan',
            'summary'
        ));
    }

    public function suratIndex(Request $request): View
    {
        $jenisList = SuratRequest::jenisList();
        $selectedJenis = (string) $request->query('jenis', '');
        $kode = trim((string) $request->query('kode', ''));
        $trackedSurat = null;
        $trackNotFound = false;

        if ($kode !== '') {
            $trackedSurat = SuratRequest::where('tracking_code', strtoupper($kode))->first();
            $trackNotFound = $trackedSurat === null;
        }

        $dusunList = collect(Monografi::where('section', 'sosial_ekonomi')->first()?->data['dusunDistribution'] ?? [])
            ->pluck('name')
            ->filter()
            ->values()
            ->all();

        if (empty($dusunList)) {
            $dusunList = ['Dusun 1', 'Dusun 2', 'Dusun 3', 'Dusun 4', 'Dusun 5', 'Dusun 6'];
        }

        return view('frontend.surat.index', compact(
            'jenisList',
            'selectedJenis',
            'dusunList',
            'kode',
            'trackedSurat',
            'trackNotFound'
        ));
    }

    public function storeSurat(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jenis_surat' => ['required', 'string', 'max:150'],
            'nama_pemohon' => ['required', 'string', 'max:150'],
            'nik' => ['required', 'digits:16'],
            'no_hp' => ['required', 'string', 'min:10', 'max:30'],
            'dusun' => ['required', 'string', 'max:50'],
            'alamat' => ['required', 'string', 'max:255'],
            'keperluan' => ['required', 'string', 'min:5', 'max:1000'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $digits = preg_replace('/[^0-9]/', '', $validated['no_hp']) ?? '';
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        do {
            $code = 'SRT-'.date('Y').'-'.strtoupper(Str::random(4));
        } while (SuratRequest::where('tracking_code', $code)->exists());

        $surat = SuratRequest::create([
            'tracking_code' => $code,
            'jenis_surat' => $validated['jenis_surat'],
            'nama_pemohon' => $validated['nama_pemohon'],
            'nik' => $validated['nik'],
            'no_hp' => $digits ?: $validated['no_hp'],
            'dusun' => $validated['dusun'],
            'alamat' => $validated['alamat'],
            'keperluan' => $validated['keperluan'],
            'keterangan' => $validated['keterangan'] ?? null,
            'status' => 'Diajukan',
        ]);

        return redirect()
            ->route('surat.index', ['kode' => $surat->tracking_code])
            ->with('surat_success', "Permohonan surat berhasil diajukan! Simpan kode pelacakan Anda: {$surat->tracking_code}");
    }

    public function tentang(Request $request, string $sub = 'profil-sejarah'): View
    {
        $validSubs = ['profil-sejarah', 'pemerintahan', 'kegiatan', 'galeri', 'saran'];
        if (! in_array($sub, $validSubs, true)) {
            $sub = 'profil-sejarah';
        }

        $pejabats = collect();
        $kegiatans = collect();
        $galeris = collect();
        $sarans = collect();
        $galleryFilter = (string) $request->query('kategori', 'All');

        if ($sub === 'pemerintahan') {
            $pejabats = Pejabat::orderBy('sort_order')->orderBy('id')->get();
        } elseif ($sub === 'kegiatan') {
            $kegiatans = Kegiatan::orderByDesc('id')->paginate(8)->withQueryString();
        } elseif ($sub === 'galeri') {
            $galeriQuery = Galeri::orderByDesc('id');
            if ($galleryFilter !== 'All' && $galleryFilter !== '') {
                $galeriQuery->where('category', $galleryFilter);
            }
            $galeris = $galeriQuery->paginate(9)->withQueryString();
        } elseif ($sub === 'saran') {
            $sarans = SaranMasukan::latest()->paginate(10)->withQueryString();
        }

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
        $sort = (string) $request->query('sort', 'terbaru');
        $onlyAvailable = $request->boolean('available');

        $pelapaks = Pelapak::orderBy('id')->get();
        $categories = Product::select('category')->distinct()->orderBy('category')->pluck('category');
        $categoryCounts = Product::selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');
        $totalAllProducts = Product::count();

        $query = Product::with('pelapak');

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('pelapak', fn ($pq) => $pq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($category !== '' && $category !== 'Semua') {
            $query->where('category', $category);
        }

        if ($onlyAvailable) {
            $query->where('is_available', true);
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

        if ($sort === 'termurah') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'termahal') {
            $query->orderBy('price', 'desc');
        } else {
            $query->orderByDesc('id');
        }

        $products = $query->paginate(9)->withQueryString();

        return view('frontend.lapak.index', compact(
            'products',
            'pelapaks',
            'categories',
            'categoryCounts',
            'totalAllProducts',
            'search',
            'category',
            'pelapakSlug',
            'selectedPelapak',
            'sort',
            'onlyAvailable'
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
            'name' => trim((string) ($validated['name'] ?? '')) ?: 'Warga Desa',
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
        $validated = $request->validateWithBag('newsletter', [
            'email' => ['required', 'email', 'max:150'],
        ]);

        Newsletter::firstOrCreate(['email' => strtolower(trim($validated['email']))]);

        return back()->with('newsletter_success', 'Terima kasih! Email Anda telah terdaftar untuk menerima berita dan pengumuman Desa Rejosari.');
    }

    public function sitemap(): Response
    {
        $urls = [
            route('home'),
            route('berita.index'),
            route('monografi.index', 'kependudukan'),
            route('monografi.index', 'sosial-ekonomi'),
            route('monografi.index', 'prasarana'),
            route('apbdes.index'),
            route('surat.index'),
            route('tentang.index', 'profil-sejarah'),
            route('tentang.index', 'pemerintahan'),
            route('tentang.index', 'kegiatan'),
            route('tentang.index', 'galeri'),
            route('tentang.index', 'saran'),
            route('lapak.index'),
        ];

        foreach (Berita::select('slug')->orderByDesc('id')->get() as $b) {
            $urls[] = route('berita.show', $b->slug);
        }
        foreach (Banner::select('slug')->orderByDesc('id')->get() as $bn) {
            $urls[] = route('banner.show', $bn->slug);
        }
        foreach (Product::select('slug')->orderByDesc('id')->get() as $p) {
            $urls[] = route('lapak.show', $p->slug);
        }

        $xml = view('frontend.sitemap', compact('urls'))->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
