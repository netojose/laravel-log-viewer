<?php

namespace Netojose\LaravelLogViewer\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class LogViewerAuthorize
{
    public function handle(Request $request, Closure $next): Response
    {
        $gate = config('log-viewer.gate');

        if ($gate && ! Gate::check($gate)) {
            abort(403, 'Unauthorized to access Log Viewer.');
        }

        return $next($request);
    }
}
