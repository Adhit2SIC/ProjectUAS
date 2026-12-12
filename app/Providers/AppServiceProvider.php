<?php

namespace App\Providers;

use App\Models\Notifikasi;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('*', function ($view) {
            if (Auth::check()) {
                $notifikasis = Notifikasi::where('user_id', Auth::id())
                    ->latest()
                    ->take(10)
                    ->get();

                $unreadNotifCount = Notifikasi::where('user_id', Auth::id())
                    ->where('is_read', false)
                    ->count();

                $view->with(compact('notifikasis', 'unreadNotifCount'));
            }
        });
    }
}
