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
        // Dipakai untuk menyembunyikan menu dan tombol khusus Admin
        Gate::define('admin', fn (User $user) => $user->role === 'admin');

        // AdminLTE 3 memakai Bootstrap 4
        Paginator::useBootstrapFour();
    }
}
