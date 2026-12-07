<?php

namespace App\Providers;

use App\Models\User;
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
        // Access levels for "can:" middleware: Admin > Manager > Client
        Gate::define(User::ROLE_CLIENT, fn (User $user) => $user->hasRole(User::ROLE_CLIENT));
        Gate::define(User::ROLE_MANAGER, fn (User $user) => $user->hasRole(User::ROLE_MANAGER));
        Gate::define(User::ROLE_ADMIN, fn (User $user) => $user->hasRole(User::ROLE_ADMIN));
    }
}
