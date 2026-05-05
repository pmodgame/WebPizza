<?php

namespace App\Providers;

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
        \Illuminate\Support\Facades\View::composer(['banhang.layout.header', 'banhang.checkout'], function (\Illuminate\View\View $view) {
            if (\Illuminate\Support\Facades\Session::has('cart')) {
                $oldCart = \Illuminate\Support\Facades\Session::get('cart');
                $cart = new \App\Models\Cart($oldCart);
                $view->with([
                    'cart' => \Illuminate\Support\Facades\Session::get('cart'),
                    'productCarts' => $cart->items,
                    'totalPrice' => $cart->totalPrice,
                    'totalQty' => $cart->totalQty
                ]);
            }
        });
    }
}
