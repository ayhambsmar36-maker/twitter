<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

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
        //
        Paginator::useBootstrapFive();
        //   role

        Gate::define('admin', function (User $user): bool {

            return $user->is_admin == 1;
        });


        // premisssion
        Gate::define('profile.edit', function (User $user): bool {

            return $user->id == Auth::user()->id;
        });
    }
}
