<?php

namespace App\Providers;

use App\Services\CartService;
use Illuminate\Support\Facades\URL;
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
        if ($this->app->environment('production') || str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        View::composer('layouts.app', function ($view) {
            $cart = app(CartService::class);
            $groups = $cart->groupedByRestaurant();
            $view->with([
                'navCartCount' => $groups->sum(fn ($g) => $g['items']->sum('quantity')),
                'navCartRestoCount' => $groups->count(),
            ]);
        });
    }
}
