<?php

namespace App\Providers;

use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale(config('app.locale', 'id'));

        View::composer(['frontend.*', 'backend.*', 'errors.*'], function ($view): void {
            $view->with('siteSettings', Setting::allSettings());
        });
    }
}
