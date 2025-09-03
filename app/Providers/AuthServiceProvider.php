<?php

namespace App\Providers;

use App\Domains\Auth\Models\Role\Role;
use App\Domains\Auth\Policies\PermissionPolicy;
use App\Domains\Auth\Policies\RolePolicy;
use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Policies\StationPolicy;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Laravel\Passport\Passport;
use Spatie\Permission\Models\Permission;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * array<class-string, class-string>
     */
    protected $policies = [
        Role::class => RolePolicy::class,
        Permission::class => PermissionPolicy::class,
        Station::class => StationPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        ResetPassword::createUrlUsing(function ($notifiable, $token) {
            return config('app.frontend_url')."/auth/reset-password/$token?email={$notifiable->getEmailForPasswordReset()}";
        });

        // Implicitly grant "superadmin" role all permissions
        // This works in the app by using gate-related functions like auth()->user->can() and @can()
        Gate::before(function ($user, $ability) {
            return $user->hasRole('superadmin') ? true : null;
        });

        Passport::routes();

        if (app()->environment('production')) {
            Passport::tokensExpireIn(now()->addHour());
            Passport::refreshTokensExpireIn(now()->addDays(1));
        }
    }
}
