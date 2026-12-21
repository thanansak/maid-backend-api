<?php

namespace App\Providers;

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
        // Developer bypass — เข้าถึงทุก permission โดยไม่ต้อง assign
        Gate::before(function ($user) {
            if ($user->hasRole('developer')) {
                return true;
            }
        });
    }
}
