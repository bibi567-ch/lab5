<?php

namespace App\Providers;

// Agrega estos use statements
use App\Repositories\FileTaskRepository;
use App\Repositories\TaskRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Agrega esta línea en el método register()
        $this->app->bind(TaskRepositoryInterface::class, FileTaskRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}