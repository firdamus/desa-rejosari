<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    use HandlesImageUpload;

    public function edit(): View
    {
        $settings = Setting::allSettings();

        return view('backend.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'village_name' => ['required', 'string', 'max:120'],
            'district_name' => ['required', 'string', 'max:120'],
            'regency_name' => ['required', 'string', 'max:150'],
            'province_name' => ['required', 'string', 'max:120'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'kemendagri_code' => ['nullable', 'string', 'max:40'],
            'tagline' => ['nullable', 'string', 'max:150'],
            'logo' => ['nullable', 'string', 'max:500'],
            'logo_file' => ['nullable', 'image', 'max:2048'],
            'hero_badge' => ['required', 'string', 'max:150'],
            'hero_title' => ['required', 'string', 'max:150'],
            'hero_subtitle' => ['required', 'string', 'max:600'],
            'about_short' => ['required', 'string', 'max:1500'],
            'history_text' => ['required', 'string', 'max:5000'],
            'vision' => ['required', 'string', 'max:1000'],
            'missions' => ['required', 'string', 'max:3000'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:150'],
            'service_hours' => ['required', 'string', 'max:120'],
            'rw_count' => ['required', 'integer', 'min:0', 'max:999'],
            'rt_count' => ['required', 'integer', 'min:0', 'max:9999'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'elevation' => ['required', 'string', 'max:60'],
            'map_zoom' => ['required', 'integer', 'between:5,20'],
            'geotag_label' => ['required', 'string', 'max:150'],
            'border_north' => ['required', 'string', 'max:150'],
            'border_east' => ['required', 'string', 'max:150'],
            'border_south' => ['required', 'string', 'max:150'],
            'border_west' => ['required', 'string', 'max:150'],
            'social_facebook' => ['nullable', 'url', 'max:255'],
            'social_instagram' => ['nullable', 'url', 'max:255'],
            'social_youtube' => ['nullable', 'url', 'max:255'],
            'social_tiktok' => ['nullable', 'url', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:300'],
        ]);

        $current = Setting::allSettings();
        $logo = $this->resolveImage($request, 'logo_file', 'logo', $current['logo'] ?? '/images/logo.png', $current['logo'] ?? null);

        unset($validated['logo_file']);
        $validated['logo'] = $logo;

        Setting::setMany($validated, 'general');

        return back()->with('success', 'Pengaturan website desa dan koordinat geotagging berhasil diperbarui.');
    }
}
