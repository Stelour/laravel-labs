<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Kriteriy;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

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
        Paginator::defaultView('pagination::bootstrap-3');

        Gate::define('destroy-kriteriy', function (User $user, Kriteriy $kriteriy) {
            return $user->is_admin OR $kriteriy->maksimalnyy_ball < 10;
        });

        Gate::define('update-kriteriy', function (User $user, Kriteriy $kriteriy) {
            return $user->is_admin OR $kriteriy->maksimalnyy_ball < 20;
        });
    }
}
