<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // only admin can access admin routes
        Gate::define('admin-only', function ($user) {
            return $user->role === 'admin';
        });

        // leader or admin can manage clubs
        Gate::define('manage-club', function ($user) {
            return in_array($user->role, ['admin', 'leader']);
        });
    }
}