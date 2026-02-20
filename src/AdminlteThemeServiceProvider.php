<?php

namespace Vasu\AdminlteTheme;

use Illuminate\Support\ServiceProvider;

class AdminlteThemeServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Load routes automatically
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');

        // Load views
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'vasu-theme');

        // Publish views
        $this->publishes([
            __DIR__ . '/../resources/views' =>
                resource_path('views/vendor/vasu-theme'),
        ], 'vasu-theme-views');

        // Publish CSS
        $this->publishes([
            __DIR__ . '/../public' =>
                public_path('vendor/vasu-theme'),
        ], 'vasu-theme-assets');

        // Publish config
        $this->publishes([
            __DIR__ . '/../config/admin-theme-vasu.php' =>
                config_path('admin-theme-vasu.php'),
        ], 'vasu-theme-config');

        if ($this->app->runningInConsole()) {
            $this->commands([
                Console\InstallCommand::class,
            ]);
        }
    }
}