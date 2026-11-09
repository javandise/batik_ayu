<?php

namespace App\Providers;

use App\Services\Cart;
use Illuminate\Support\Facades\URL;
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
        // ponytail: forceScheme dihapus, trustProxies menangani scheme di belakang tunnel/proxy.
        // PROD: pastikan APP_URL https di .env production; forceRootUrl di bawah mencegah host
        // request langsung (IP/localhost) bocor ke URL yang di-generate.
        URL::forceRootUrl(config('app.url'));

        \Illuminate\Pagination\Paginator::defaultView('vendor.pagination.theme');

        View::composer('components.layout.header', fn ($view) => $view->with('cartCount', app(Cart::class)->count()));
    }
}
