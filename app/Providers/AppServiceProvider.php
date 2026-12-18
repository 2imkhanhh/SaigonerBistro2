<?php

namespace App\Providers;

use App\Models\OpeningHour;
use App\Models\SiteSetting;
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
        View::composer(['layouts.public', 'partials.*', 'public.*'], function ($view) {
            $view->with('settings', SiteSetting::allKeyed());
            $view->with('summaryHours', OpeningHour::query()
                ->where('show_in_summary', true)
                ->orderBy('sort_order')
                ->get());
        });
    }
}
