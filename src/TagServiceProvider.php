<?php

namespace Mimhab\Tag;

use Illuminate\Support\ServiceProvider;

class TagServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/config.php'=>config_path('tag.php')
        ],'tag-config');
        $this->loadRoutesFrom(__DIR__."/../routes/web.php");
        $this->loadRoutesFrom(__DIR__."/../routes/api.php");
        $this->loadMigrationsFrom(__DIR__."/../database/migrations");
    
    }
}
