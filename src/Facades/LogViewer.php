<?php

namespace Netojose\LaravelLogViewer\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array  files()
 * @method static string resolve(string $key)
 * @method static array  read(string $key, int $page = 1, ?string $level = null)
 * @method static array  parse(string $content)
 * @method static \Symfony\Component\HttpFoundation\StreamedResponse download(string $key)
 * @method static void   clear(string $key)
 *
 * @see \Netojose\LaravelLogViewer\LogViewerManager
 */
class LogViewer extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'log-viewer';
    }
}
