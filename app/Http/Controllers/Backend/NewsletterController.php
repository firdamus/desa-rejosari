<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NewsletterController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $query = Newsletter::latest();

        if ($q !== '') {
            $query->where('email', 'like', "%{$q}%");
        }

        $newsletters = $query->paginate(20)->withQueryString();

        return view('backend.newsletter.index', compact('newsletters', 'q'));
    }

    public function export(): StreamedResponse
    {
        $filename = 'subscriber-newsletter-rejosari-'.date('Ymd-His').'.csv';

        return response()->streamDownload(function (): void {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }
            fputcsv($out, ['ID', 'Email', 'Tanggal Daftar']);
            Newsletter::latest()->chunk(200, function ($rows) use ($out): void {
                foreach ($rows as $row) {
                    fputcsv($out, [
                        $row->id,
                        $row->email,
                        $row->created_at?->format('Y-m-d H:i:s'),
                    ]);
                }
            });
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function destroy(Newsletter $newsletter): RedirectResponse
    {
        $newsletter->delete();

        return back()->with('success', 'Subscriber newsletter berhasil dihapus.');
    }
}
