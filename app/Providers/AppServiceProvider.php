<?php

namespace App\Providers;

use App\Models\User;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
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

        // Scramble : declare l'authentification par token (Bearer) pour que
        // la doc propose un champ « token » et l'envoie avec les requetes.
        Scramble::afterOpenApiGenerated(function (OpenApi $openApi) {
            $openApi->secure(SecurityScheme::http('bearer'));
        });
    }
}
