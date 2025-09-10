<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use \App\Repositories\UserRepository;
use \App\Repositories\TaskRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UserRepository::class, fn() => new UserRepository(new \App\Models\User));
        $this->app->bind(TaskRepository::class, fn() => new TaskRepository(new \App\Models\Task));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
