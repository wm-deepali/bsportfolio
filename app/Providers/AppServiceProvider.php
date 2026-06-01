<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Service;
use App\Models\Page;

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

        View::composer('*', function ($view) {

            $view->with(
                'dynamicPages',

                Page::where('status', 1)
                    ->latest()
                    ->get()

            );

        });

        View::composer('*', function ($view) {

            $view->with(
                'headerServices',
                Service::where('status', 1)
                    ->orderBy('title')
                    ->get()
            );

        });
    }

}
