<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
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
        Paginator::defaultView('pagination::bootstrap-5');

        Gate::define('modify-hero', function (User $user)
        {
            return $user->is_admin;
        });

        Gate::define('create-hero', function (User $user)
        {
            return $user->is_admin;
        });

        Gate::define('destroy-hero', function (User $user)
        {
            return $user->is_admin;
        });
    }
}
