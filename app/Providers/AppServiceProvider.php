<?php

namespace App\Providers;

use App\Models\User;
use App\Support\ContextoAutorizacao;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(ContextoAutorizacao::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::before(function (User $user): ?bool {
            if (! $user->ativo) {
                return false;
            }

            return app(ContextoAutorizacao::class)->ehAdministrador($user) ? true : null;
        });
    }
}
