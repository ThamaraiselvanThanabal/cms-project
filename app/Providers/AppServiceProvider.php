<?php

namespace App\Providers;

use App\Models\Post;
use App\Policies\PostPolicy;
use App\Services\PostService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(PostService::class, function () {
            return new PostService();
        });
    }

    public function boot(): void
    {
        Gate::policy(Post::class, PostPolicy::class);
    }
}
