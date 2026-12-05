<?php

namespace App\Http\Controllers\Backend\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

trait HandlesImageUpload
{
    protected function resolveImage(
        Request $request,
        string $fileField = 'image_file',
        string $urlField = 'image',
        ?string $fallback = null,
        ?string $previousImage = null
    ): string {
        if ($request->hasFile($fileField)) {
            $file = $request->file($fileField);
            $dir = public_path('uploads');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            $ext = strtolower((string) ($file->guessExtension() ?: $file->extension() ?: 'jpg'));
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
            if (! in_array($ext, $allowed, true)) {
                $ext = 'jpg';
            }

            $filename = time().'_'.Str::random(8).'.'.$ext;
            $file->move($dir, $filename);
            $newPath = '/uploads/'.$filename;

            if ($previousImage && $previousImage !== $newPath) {
                $this->deleteUploadedImage($previousImage);
            }

            return $newPath;
        }

        $url = trim((string) $request->input($urlField, ''));
        if ($url !== '' && $this->isSafeImageUrl($url)) {
            if ($previousImage && $previousImage !== $url) {
                $this->deleteUploadedImage($previousImage);
            }

            return $url;
        }

        return $fallback ?? '/images/kantor-desa-rejosari-baru.jpg';
    }

    protected function isSafeImageUrl(string $url): bool
    {
        if (str_starts_with($url, '/')) {
            return ! str_starts_with($url, '//');
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true);
    }

    protected function deleteUploadedImage(?string $path): void
    {
        if (! $path || ! str_starts_with($path, '/uploads/')) {
            return;
        }

        $relative = ltrim($path, '/');
        $fullPath = public_path($relative);
        $uploadsRoot = realpath(public_path('uploads'));
        $targetReal = realpath($fullPath);

        if ($uploadsRoot && $targetReal && str_starts_with($targetReal, $uploadsRoot) && is_file($targetReal)) {
            @unlink($targetReal);
        }
    }

    protected function normalizeWhatsappNumber(string $raw): string
    {
        $digits = preg_replace('/[^0-9]/', '', $raw) ?? '';
        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }
}
