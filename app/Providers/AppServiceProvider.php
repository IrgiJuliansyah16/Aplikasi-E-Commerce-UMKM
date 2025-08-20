<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
        Paginator::useBootstrap();

        // Share unread notifications count with all views for authenticated sellers
        View::composer('*', function ($view) {
            if (Auth::check() && Auth::user()->role === 'seller') {
                $unreadCount = Notification::where('seller_id', Auth::id())
                    ->where('is_read', false)
                    ->count();
                $view->with('unreadNotificationsCount', $unreadCount);
            } else {
                $view->with('unreadNotificationsCount', 0);
            }
        });
    }
}
