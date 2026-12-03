<?php

namespace App\Providers;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Throwable;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        Gate::before(function (User $user) {
            if ($user->isAdmin()) {
                return true;
            }

            return null;
        });

        try {
            if (! Schema::hasTable('permissions')) {
                return;
            }
        } catch (Throwable) {
            return;
        }

        $permissionNames = Cache::get('app_permission_gates');
        if (! is_array($permissionNames) || ($permissionNames !== [] && ! is_string($permissionNames[0] ?? null))) {
            $permissionNames = Permission::query()->pluck('name')->all();
            Cache::put('app_permission_gates', array_values($permissionNames), 300);
        }

        foreach ($permissionNames as $permissionName) {
            if (! is_string($permissionName) || $permissionName === '') {
                continue;
            }
            Gate::define($permissionName, function (User $user) use ($permissionName) {
                if ($user->relationLoaded('permissions')) {
                    return $user->permissions->contains('name', $permissionName);
                }

                return $user->permissions()->where('name', $permissionName)->exists();
            });
        }
    }
}
