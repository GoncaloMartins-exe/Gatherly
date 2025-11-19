<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Event;
use App\Policies\ProfilePolicy;
use App\Policies\EventPolicy;
use App\Models\Report;
use App\Policies\ReportPolicy;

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
        Gate::policy(User::class, ProfilePolicy::class);
        Gate::policy(Event::class, EventPolicy::class);
        Gate::policy(Report::class, ReportPolicy::class);
    }
}
