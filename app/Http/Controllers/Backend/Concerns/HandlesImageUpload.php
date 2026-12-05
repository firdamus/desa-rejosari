<?php

namespace App\Http\Controllers\Backend\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

trait HandlesImageUpload
{
    protected function resolveImage(Request $request, string $fileField = 'image_file', string $urlField = 'image', ?string $fallback = null): string
    {
        if ($request->hasFile($fileField)) {
            $file = $request->file($fileField);
            $dir = public_path('uploads');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = time().'_'.Str::random(8).'.'.$file->getClientOriginalExtension();
            $file->move($dir, $filename);

            return '/uploads/'.$filename;
        }

        $url = trim((string) $request->input($urlField, ''));
        if ($url !== '') {
            return $url;
        }

        return $fallback ?? '/images/kantor-desa-rejosari-baru.jpg';
    }
}
