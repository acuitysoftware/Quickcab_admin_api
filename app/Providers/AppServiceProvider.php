<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\View\Components\Includes\AdminFooter;
use App\View\Components\Includes\AdminHeader;
use App\View\Components\Includes\AdminSideMenu;
use App\View\Components\Layouts\AdminLayout;
use Illuminate\Support\Facades\Blade;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        Paginator::useBootstrapFive();
        Paginator::useBootstrapFour();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Blade::component('admin-layout', AdminLayout::class);
        Blade::component('admin-header', AdminHeader::class);
        Blade::component('admin-footer', AdminFooter::class);
        Blade::component('admin-side-menu', AdminSideMenu::class);
    }
}
