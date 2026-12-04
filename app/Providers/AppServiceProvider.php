<?php

namespace App\Providers;

use App\Models\Routine;
use App\Models\User;
use App\Policies\RoutinePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Routine::class, RoutinePolicy::class);

        Gate::define('manage-users', function (User $user): bool {
            return $user->isAdmin();
        });
    }
}
