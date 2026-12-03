<?php

namespace App\Providers;

use App\Models\DataPribadi;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.app', function (ViewInstance $view): void {
            if (! $view->offsetExists('pribadi')) {
                $view->with('pribadi', DataPribadi::orderBy('id_data')->first() ?? new DataPribadi);
            }
        });
    }
}
