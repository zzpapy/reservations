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
        // Scramble (doc de l'API) : en dehors de l'environnement local,
        // seuls les administrateurs connectes peuvent voir /docs/api.
        Gate::define('viewApiDocs', function (?User $user) {
            return (bool) $user?->is_admin;
        });
    }
}
