<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\Page;

class ViewComposerServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Share navigation menu items with main layout
        View::composer('layouts.main', function ($view) {
            $navigationMenus = Page::getAllMenuItems();
            $view->with('navigationMenus', $navigationMenus);
        });
    }
}