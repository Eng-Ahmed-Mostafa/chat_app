<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Interface\User\UserInterFace::class,
            \App\Interface\User\UserRepository::class
        );
        $this->app->bind(
            \App\Interface\Message\MessageInterFace::class,
            \App\Interface\Message\MessageRepository::class
        );
        $this->app->bind(
            \App\Interface\Chat\ChatInterFace::class,
            \App\Interface\Chat\ChatRepository::class
        );
        $this->app->bind(
            \App\Interface\Group\GroupInterFace::class,
            \App\Interface\Group\GroupRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
