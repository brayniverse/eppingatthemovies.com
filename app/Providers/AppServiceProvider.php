<?php

namespace App\Providers;

use App\Models\Post;
use App\Models\Screening;
use App\Models\Sponsor;
use App\Models\VolunteerRole;
use App\Policies\ContentPolicy;
use App\Policies\RolePolicy;
use App\Policies\VolunteerRolePolicy;
use App\Services\TmdbService;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(TmdbService::class, fn ($app) => new TmdbService($app->make(HttpFactory::class)));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();

        Gate::policy(Role::class, RolePolicy::class);
        Gate::policy(Sponsor::class, ContentPolicy::class);
        Gate::policy(VolunteerRole::class, VolunteerRolePolicy::class);

        Relation::morphMap([
            'screening' => Screening::class,
            'post' => Post::class,
        ]);
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
