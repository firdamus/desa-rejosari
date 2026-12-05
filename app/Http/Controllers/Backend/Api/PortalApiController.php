<?php

namespace App\Http\Controllers\Backend\Api;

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
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PortalApiController extends Controller
{
    public function settings(): JsonResponse
    {
        return response()->json(['data' => Setting::allSettings()]);
    }

    public function heroSlides(): JsonResponse
    {
        return response()->json([
            'data' => HeroSlide::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function banners(): JsonResponse
    {
        return response()->json(['data' => Banner::orderByDesc('is_featured')->orderByDesc('id')->get()]);
    }

    public function beritas(Request $request): JsonResponse
    {
        $query = Berita::query();
        if ($request->filled('category') && $request->category !== 'Semua') {
            $query->where('category', $request->category);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn ($sub) => $sub->where('title', 'like', "%{$q}%")->orWhere('description', 'like', "%{$q}%"));
        }

        return response()->json(['data' => $query->orderBy('id', 'desc')->get()]);
    }

    public function beritaShow(string $slug): JsonResponse
    {
        $berita = Berita::where('slug', $slug)
            ->when(ctype_digit($slug), fn ($q) => $q->orWhere('id', (int) $slug))
            ->firstOrFail();
        $berita->increment('views');

        return response()->json(['data' => $berita->fresh()]);
    }

    public function monografi(): JsonResponse
    {
        $sections = Monografi::all()->pluck('data', 'section');

        return response()->json(['data' => $sections]);
    }

    public function apbdes(Request $request): JsonResponse
    {
        $query = Apbdes::orderByDesc('tahun')->orderBy('kategori')->orderBy('sort_order');
        if ($request->filled('tahun')) {
            $query->where('tahun', (int) $request->tahun);
        }

        return response()->json(['data' => $query->get()]);
    }

    public function pejabats(): JsonResponse
    {
        return response()->json(['data' => Pejabat::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function kegiatans(): JsonResponse
    {
        return response()->json(['data' => Kegiatan::orderBy('id')->get()]);
    }

    public function galeris(Request $request): JsonResponse
    {
        $query = Galeri::orderBy('id');
        if ($request->filled('category') && $request->category !== 'All') {
            $query->where('category', $request->category);
        }

        return response()->json(['data' => $query->get()]);
    }

    public function pelapaks(): JsonResponse
    {
        return response()->json(['data' => Pelapak::withCount('products')->orderBy('id')->get()]);
    }

    public function products(Request $request): JsonResponse
    {
        $query = Product::with('pelapak');
        if ($request->filled('category') && $request->category !== 'Semua') {
            $query->where('category', $request->category);
        }
        if ($request->filled('pelapak_id')) {
            $query->where('pelapak_id', $request->pelapak_id);
        }

        return response()->json(['data' => $query->orderBy('id')->get()]);
    }

    public function sarans(): JsonResponse
    {
        // Exclude private email (PII) from public API response
        $items = SaranMasukan::query()
            ->select(['id', 'name', 'category', 'message', 'status', 'response', 'responded_at', 'submitted_date', 'created_at'])
            ->latest()
            ->get();

        return response()->json(['data' => $items]);
    }

    public function storeSaran(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'category' => ['required', 'in:Aspirasi,Kritik,Saran,Aduan'],
            'message' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        $saran = SaranMasukan::create([
            'name' => trim((string) ($validated['name'] ?? '')) ?: 'Warga Desa',
            'email' => $validated['email'],
            'category' => $validated['category'],
            'message' => $validated['message'],
            'status' => 'Diterima',
            'submitted_date' => now()->translatedFormat('d F Y'),
        ]);

        return response()->json([
            'message' => 'Aspirasi berhasil dikirim.',
            'data' => $saran->only(['id', 'name', 'category', 'message', 'status', 'submitted_date', 'created_at']),
        ], 201);
    }

    public function storeNewsletter(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
        ]);

        $newsletter = Newsletter::firstOrCreate(['email' => strtolower(trim($validated['email']))]);

        return response()->json([
            'message' => 'Berhasil berlangganan newsletter Desa Rejosari.',
            'data' => $newsletter->only(['id', 'created_at']),
        ], 201);
    }
}
