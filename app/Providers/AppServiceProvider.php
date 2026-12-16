<?php

namespace App\Providers;

use App\Models\Warehouse;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        View::composer(['layouts.sidebar', 'layouts.topbar'], function ($view) {
            if (Schema::hasTable('warehouses')) {
                $view->with('activeWarehouse', Warehouse::first());
            }
        });
    }
}
