<?php

namespace App\Providers;

use App\Models\Category;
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
        // View Composer: setiap kali layouts.front tampil, kirim data kategori
        // untuk menu navigasi (navbar + footer).
        View::composer('layouts.front', function ($view) {
            $view->with('navCategories', Category::orderBy('name')->get());
        });
    }
}
