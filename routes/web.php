<?php

use Illuminate\Support\Facades\Route;
use Netojose\LaravelLogViewer\Http\Controllers\LogViewerController;
use Netojose\LaravelLogViewer\Http\Middleware\LogViewerAuthorize;

Route::prefix(config('log-viewer.prefix', 'log-viewer'))
    ->middleware(array_merge(config('log-viewer.middleware', ['web']), [LogViewerAuthorize::class]))
    ->name('log-viewer.')
    ->group(function () {

        Route::get('/', [LogViewerController::class, 'index'])
            ->name('index');

        Route::get('/{file}', [LogViewerController::class, 'show'])
            ->name('show');

        Route::get('/{file}/download', [LogViewerController::class, 'download'])
            ->name('download');

        Route::delete('/{file}', [LogViewerController::class, 'destroy'])
            ->name('destroy');
    });
