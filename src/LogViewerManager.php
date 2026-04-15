<?php

namespace Netojose\LaravelLogViewer;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LogViewerManager
{
    /**
     * Log levels recognized in Monolog single-file format.
     */
    public const LEVELS = [
        'EMERGENCY',
        'ALERT',
        'CRITICAL',
        'ERROR',
        'WARNING',
        'NOTICE',
        'INFO',
        'DEBUG',
    ];

    /**
     * Build the list of all available log files.
     *
     * The default laravel.log is always included. Extra files come from
     * the 'logs' config key.
     *
     * @return array<int, array{key: string, label: string, path: string, size: int|false, modified: int|false}>
     */
    public function files(): array
    {
        $defaults = [
            'Laravel' => storage_path('logs/laravel.log'),
        ];

        $configured = config('log-viewer.logs', []);

        $all = array_merge($defaults, is_array($configured) ? $configured : []);

        $files = [];

        foreach ($all as $label => $path) {
            $files[] = [
                'key'      => $this->slugify($label),
                'label'    => $label,
                'path'     => $path,
                'size'     => file_exists($path) ? filesize($path) : false,
                'modified' => file_exists($path) ? filemtime($path) : false,
            ];
        }

        return $files;
    }

    /**
     * Resolve an absolute path from a slug key.
     * Throws a 404 if the key is not in the configured allow-list.
     *
     * This is a security boundary: file paths are NEVER derived from raw
     * user input — only from the config allow-list.
     */
    public function resolve(string $key): string
    {
        foreach ($this->files() as $file) {
            if ($file['key'] === $key) {
                return $file['path'];
            }
        }

        abort(404, "Log file '{$key}' not found.");
    }

    /**
     * Read, parse, filter by level and paginate log entries.
     *
     * @return array{
     *   entries: array,
     *   total: int,
     *   pages: int,
     *   current_page: int,
     *   level: string|null,
     *   levels: string[],
     *   file: array,
     *   per_page: int,
     * }
     */
    public function read(string $key, int $page = 1, ?string $level = null): array
    {
        $path = $this->resolve($key);
        $fileInfo = collect($this->files())->firstWhere('key', $key);

        if (! file_exists($path)) {
            return $this->emptyResult($fileInfo, $level);
        }

        $content = file_get_contents($path);

        if ($content === false || trim($content) === '') {
            return $this->emptyResult($fileInfo, $level);
        }

        $entries = $this->parse($content);

        // Newest first
        $entries = array_reverse($entries);

        // Filter by level
        if ($level !== null && in_array(strtoupper($level), self::LEVELS, true)) {
            $normalizedLevel = strtoupper($level);
            $entries = array_values(array_filter($entries, fn($e) => $e['level'] === $normalizedLevel));
        } else {
            $level = null;
        }

        $total   = count($entries);
        $perPage = max(1, (int) config('log-viewer.per_page', 50));
        $pages   = $total > 0 ? (int) ceil($total / $perPage) : 1;
        $page    = max(1, min($page, $pages));
        $offset  = ($page - 1) * $perPage;

        $pageEntries = array_slice($entries, $offset, $perPage);

        return [
            'entries'      => $pageEntries,
            'total'        => $total,
            'pages'        => $pages,
            'current_page' => $page,
            'level'        => $level,
            'levels'       => self::LEVELS,
            'file'         => $fileInfo ?? [],
            'per_page'     => $perPage,
        ];
    }

    /**
     * Parse raw log file content into an array of structured entries.
     *
     * @return array<int, array{datetime: string, channel: string, level: string, message: string, raw: string}>
     */
    public function parse(string $content): array
    {
        // Split on the start of each log entry: a line beginning with [YYYY-
        // We use a lookahead so the delimiter itself is kept with each entry.
        $rawEntries = preg_split('/(?=^\[\d{4}-)/m', $content, -1, PREG_SPLIT_NO_EMPTY);

        if (! is_array($rawEntries)) {
            return [];
        }

        $entries = [];

        // Pattern matches: [datetime] channel.LEVEL: message
        $pattern = '/^\[(\d{4}-\d{2}-\d{2}[T ]\d{2}:\d{2}:\d{2}[^\]]*)\] (\w+)\.(\w+): (.*)/s';

        foreach ($rawEntries as $raw) {
            $raw = rtrim($raw);

            if (! preg_match($pattern, $raw, $matches)) {
                continue;
            }

            $entries[] = [
                'datetime' => trim($matches[1]),
                'channel'  => $matches[2],
                'level'    => strtoupper($matches[3]),
                'message'  => rtrim($matches[4]),
                'raw'      => $raw,
            ];
        }

        return $entries;
    }

    /**
     * Stream a log file as a download response.
     */
    public function download(string $key): StreamedResponse
    {
        $path  = $this->resolve($key);
        $label = collect($this->files())->firstWhere('key', $key)['label'] ?? $key;
        $filename = strtolower(str_replace(' ', '-', $label)) . '.log';

        if (! file_exists($path)) {
            abort(404, 'Log file does not exist.');
        }

        return response()->streamDownload(function () use ($path) {
            $handle = fopen($path, 'rb');
            if ($handle === false) {
                return;
            }
            while (! feof($handle)) {
                echo fread($handle, 8192);
            }
            fclose($handle);
        }, $filename, [
            'Content-Type'        => 'text/plain',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Truncate (clear) a log file.
     */
    public function clear(string $key): void
    {
        $path = $this->resolve($key);

        if (! file_exists($path)) {
            return;
        }

        if (! is_writable($path)) {
            abort(403, 'Log file is not writable.');
        }

        $handle = fopen($path, 'w');
        if ($handle !== false) {
            fclose($handle);
        }
    }

    /**
     * Convert a label string to a URL-safe slug.
     */
    private function slugify(string $label): string
    {
        $slug = strtolower($label);
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        return trim($slug, '-');
    }

    /**
     * Return an empty result structure.
     */
    private function emptyResult(?array $fileInfo, ?string $level): array
    {
        return [
            'entries'      => [],
            'total'        => 0,
            'pages'        => 1,
            'current_page' => 1,
            'level'        => $level,
            'levels'       => self::LEVELS,
            'file'         => $fileInfo ?? [],
            'per_page'     => (int) config('log-viewer.per_page', 50),
        ];
    }
}
