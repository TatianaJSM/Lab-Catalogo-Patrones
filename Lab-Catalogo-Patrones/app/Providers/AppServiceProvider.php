<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            \App\Contracts\IRazaFactory::class,
            \App\Factories\RazaFactory::class
        );

        $this->app->bind(
            \App\Contracts\IAnimalRepository::class,
            \App\Repositories\EloquentAnimalRepository::class
        );
    }

    public function boot(): void
    {
        //
    }
}
