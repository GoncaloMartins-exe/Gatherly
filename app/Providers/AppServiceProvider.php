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
use App\Models\Comment;
use App\Policies\CommentPolicy;
use App\Policies\AdminPolicy;
use Illuminate\Pagination\Paginator;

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
        Paginator::useBootstrapFive();
        
        Gate::policy(User::class, ProfilePolicy::class);
        Gate::policy(Event::class, EventPolicy::class);
        Gate::policy(Report::class, ReportPolicy::class);
        Gate::policy(Comment::class, CommentPolicy::class);
        Gate::define('admin.view', [AdminPolicy::class, 'viewAny']);
        Gate::define('admin.update', [AdminPolicy::class, 'update']);
        Gate::define('admin.delete', [AdminPolicy::class, 'delete']);
        Gate::define('admin.create', [AdminPolicy::class, 'create']);
    }
}
