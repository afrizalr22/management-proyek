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
        Gate::define('access-managed-user', function (User $actor, User $target): bool {
            if ($actor->hasRole('owner')) {
                return true;
            }

            return $actor->hasRole('admin')
                && $target->hasAnyRole(['mandor', 'pekerja'])
                && !$target->hasAnyRole(['owner', 'admin']);
        });
    }
}
