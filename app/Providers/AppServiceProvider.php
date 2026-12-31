<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Lazy loading and misspelled attributes fail in development and tests.
        Model::shouldBeStrict(! $this->app->isProduction());

        JsonResource::withoutWrapping();

        // Users, imprint and backups. Everything else is open to any account.
        Gate::define('administer', fn (User $user) => $user->isAdmin());

        // Moving an instrument needs no account, so it is limited per address.
        RateLimiter::for('public-write', fn (Request $request) => Limit::perMinute(30)
            ->by((string) ($request->user()->id ?? $request->ip())));
    }
}
