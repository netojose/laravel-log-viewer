<?php

namespace Netojose\LaravelLogViewer\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\App;
use Netojose\LaravelLogViewer\LogViewerManager;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LogViewerController extends Controller
{
    public function __construct(protected LogViewerManager $manager) {}

    /**
     * List all available log files.
     */
    public function index()
    {
        $files = $this->manager->files();

        return view('log-viewer::index', compact('files'));
    }

    /**
     * Show parsed log entries for a specific file.
     */
    public function show(Request $request, string $file)
    {
        $page  = max(1, (int) $request->query('page', 1));
        $level = $request->query('level');

        $data = $this->manager->read($file, $page, $level ?: null);

        return view('log-viewer::show', $data);
    }

    /**
     * Stream a log file as a download.
     */
    public function download(string $file): StreamedResponse
    {
        return $this->manager->download($file);
    }

    /**
     * Clear (truncate) a log file.
     */
    public function destroy(string $file): RedirectResponse
    {
        $this->manager->clear($file);

        return redirect()
            ->route('log-viewer.show', $file)
            ->with('success', 'Log file cleared successfully.');
    }
}
