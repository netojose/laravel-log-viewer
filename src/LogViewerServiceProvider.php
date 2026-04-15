<?php

namespace Netojose\LaravelLogViewer;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class LogViewerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/log-viewer.php',
            'log-viewer'
        );

        $this->app->singleton('log-viewer', function () {
            return new LogViewerManager();
        });
    }

    public function boot(): void
    {
        // Views
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'log-viewer');

        // Routes — only when enabled
        if (config('log-viewer.enabled', true)) {
            $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        }

        // Publishable assets
        $this->publishes([
            __DIR__ . '/../config/log-viewer.php' => config_path('log-viewer.php'),
        ], 'log-viewer-config');

        $this->publishes([
            __DIR__ . '/../resources/views' => resource_path('views/vendor/log-viewer'),
        ], 'log-viewer-views');

        // Default gate definition.
        // Override this in your AppServiceProvider to restrict access:
        //
        //   Gate::define('viewLogViewer', function ($user) {
        //       return in_array($user->email, ['admin@example.com']);
        //   });
        //
        Gate::define('viewLogViewer', function ($user = null) {
            return $this->app->environment('local');
        });
    }
}
