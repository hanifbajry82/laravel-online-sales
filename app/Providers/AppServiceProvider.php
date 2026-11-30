<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Paksa URL menggunakan HTTPS ketika aplikasi berjalan di production.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Menggunakan tampilan pagination kustom.
        Paginator::defaultView('pagination.default');
    }
}
