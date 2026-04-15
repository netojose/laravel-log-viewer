<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Enable / Disable Log Viewer
    |--------------------------------------------------------------------------
    | When set to false, the package routes will not be registered and the
    | log viewer will be completely inaccessible.
    */
    'enabled' => env('LOG_VIEWER_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Route Prefix
    |--------------------------------------------------------------------------
    | The URI prefix under which all log viewer routes will be registered.
    | Default: /log-viewer
    */
    'prefix' => env('LOG_VIEWER_PREFIX', 'log-viewer'),

    /*
    |--------------------------------------------------------------------------
    | Middleware
    |--------------------------------------------------------------------------
    | Middleware applied to all log viewer routes. The package's own
    | authorization middleware is appended automatically.
    */
    'middleware' => ['web'],

    /*
    |--------------------------------------------------------------------------
    | Authorization Gate
    |--------------------------------------------------------------------------
    | The gate used to determine if the current user can access the log viewer.
    | By default the package defines this gate to allow access only in the
    | 'local' environment. Override it in your AppServiceProvider:
    |
    |   Gate::define('viewLogViewer', function ($user) {
    |       return in_array($user->email, ['admin@example.com']);
    |   });
    |
    | Set to null to disable gate checks entirely (not recommended in production).
    */
    'gate' => 'viewLogViewer',

    /*
    |--------------------------------------------------------------------------
    | Additional Log Files
    |--------------------------------------------------------------------------
    | The default laravel.log is always available. Add extra log files here
    | using a human-readable label as the key and the absolute path as value.
    |
    | Example:
    |   'logs' => [
    |       'Worker'   => storage_path('logs/worker.log'),
    |       'Scheduler' => storage_path('logs/scheduler.log'),
    |   ],
    */
    'logs' => [],

    /*
    |--------------------------------------------------------------------------
    | Entries Per Page
    |--------------------------------------------------------------------------
    | Number of log entries to display per page.
    */
    'per_page' => (int) env('LOG_VIEWER_PER_PAGE', 50),

];
