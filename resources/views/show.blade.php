@extends('log-viewer::layout')

@section('content')

@php
    $fileKey   = $file['key']   ?? '';
    $fileLabel = $file['label'] ?? $fileKey;
    $fileSize  = $file['size']  ?? false;

    $levelColors = [
        'EMERGENCY' => '#581c87',
        'ALERT'     => '#7c3aed',
        'CRITICAL'  => '#dc2626',
        'ERROR'     => '#ef4444',
        'WARNING'   => '#f59e0b',
        'NOTICE'    => '#0ea5e9',
        'INFO'      => '#3b82f6',
        'DEBUG'     => '#6b7280',
    ];

    $query = request()->except('page');
@endphp

<a href="{{ route('log-viewer.index') }}" class="back-link">&#8592; All Log Files</a>

<div class="page-header">
    <h1 class="page-title">
        {{ $fileLabel }}
        @if ($fileSize !== false)
            <span style="font-size:13px;font-weight:400;color:#64748b;margin-left:8px;">
                {{ number_format($fileSize / 1024, 1) }} KB
            </span>
        @endif
    </h1>

    <div class="btn-group">
        <a href="{{ route('log-viewer.download', $fileKey) }}" class="btn btn-secondary btn-sm">
            Download
        </a>
        <form method="POST"
              action="{{ route('log-viewer.destroy', $fileKey) }}"
              onsubmit="return confirm('Clear this log file? This cannot be undone.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Clear</button>
        </form>
    </div>
</div>

{{-- Level filter tabs --}}
<div class="level-filters">
    <a href="{{ route('log-viewer.show', $fileKey) }}"
       class="level-filter level-filter-ALL {{ $level === null ? 'active' : '' }}">
        All
        <span style="font-size:11px;opacity:.8;">({{ $total }})</span>
    </a>

    @foreach ($levels as $lvl)
        @php
            $color = $levelColors[$lvl] ?? '#6b7280';
            $isActive = strtoupper($level ?? '') === $lvl;
            $href = route('log-viewer.show', $fileKey) . '?' . http_build_query(['level' => $lvl]);
        @endphp
        <a href="{{ $href }}"
           class="level-filter {{ $isActive ? 'active' : '' }}"
           style="background:{{ $color }};color:#fff;">
            {{ $lvl }}
        </a>
    @endforeach
</div>

{{-- Stats row --}}
@if ($total > 0)
    <p style="font-size:12px;color:#64748b;margin-bottom:12px;">
        Showing {{ ($current_page - 1) * $per_page + 1 }}–{{ min($current_page * $per_page, $total) }}
        of {{ number_format($total) }} entr{{ $total === 1 ? 'y' : 'ies' }}
        @if ($level) &nbsp;&bull;&nbsp; filtered by <strong>{{ $level }}</strong> @endif
    </p>
@endif

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:155px;">Date / Time</th>
                    <th style="width:80px;">Channel</th>
                    <th style="width:100px;">Level</th>
                    <th>Message</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($entries as $i => $entry)
                    @php $uid = $current_page . '_' . $i; @endphp
                    <tr>
                        <td data-label="Date/Time" class="mono" style="white-space:nowrap;color:#64748b;">
                            {{ $entry['datetime'] }}
                        </td>
                        <td data-label="Channel" class="mono" style="color:#64748b;">{{ $entry['channel'] }}</td>
                        <td data-label="Level">
                            @php
                                $lvl = $entry['level'];
                                $color = $levelColors[$lvl] ?? '#6b7280';
                            @endphp
                            <span class="badge" style="background:{{ $color }};color:#fff;">
                                {{ $lvl }}
                            </span>
                        </td>
                        <td data-label="Message">
                            @php
                                $msg   = $entry['message'];
                                $short = mb_substr($msg, 0, 200);
                                $long  = mb_strlen($msg) > 200;
                            @endphp

                            <span class="msg-short">{{ $short }}{{ $long ? '…' : '' }}</span>

                            @if ($long)
                                <input type="checkbox" id="toggle-{{ $uid }}" class="msg-toggle">
                                <div class="msg-full">{{ $msg }}</div>
                                <label for="toggle-{{ $uid }}" class="expand-btn">
                                    &#9660; show full message
                                </label>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <strong>No log entries found.</strong>
                                @if ($level)
                                    <p>No <strong>{{ $level }}</strong> entries in this file.</p>
                                @else
                                    <p>The log file is empty.</p>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if ($pages > 1)
        <div class="pagination">
            @php
                $prevQuery = array_merge($query, ['page' => $current_page - 1]);
                $nextQuery = array_merge($query, ['page' => $current_page + 1]);
            @endphp

            <a href="{{ route('log-viewer.show', $fileKey) }}?{{ http_build_query(array_merge($query, ['page' => 1])) }}"
               class="page-link {{ $current_page === 1 ? 'disabled' : '' }}">
                &laquo;
            </a>

            <a href="{{ route('log-viewer.show', $fileKey) }}?{{ http_build_query($prevQuery) }}"
               class="page-link {{ $current_page === 1 ? 'disabled' : '' }}">
                &lsaquo;
            </a>

            @php
                $start = max(1, $current_page - 3);
                $end   = min($pages, $current_page + 3);
            @endphp

            @for ($p = $start; $p <= $end; $p++)
                <a href="{{ route('log-viewer.show', $fileKey) }}?{{ http_build_query(array_merge($query, ['page' => $p])) }}"
                   class="page-link {{ $p === $current_page ? 'active' : '' }}">
                    {{ $p }}
                </a>
            @endfor

            <a href="{{ route('log-viewer.show', $fileKey) }}?{{ http_build_query($nextQuery) }}"
               class="page-link {{ $current_page === $pages ? 'disabled' : '' }}">
                &rsaquo;
            </a>

            <a href="{{ route('log-viewer.show', $fileKey) }}?{{ http_build_query(array_merge($query, ['page' => $pages])) }}"
               class="page-link {{ $current_page === $pages ? 'disabled' : '' }}">
                &raquo;
            </a>
        </div>
    @endif
</div>

<script>
    // Toggle expand-btn label text when checkbox changes
    document.querySelectorAll('.msg-toggle').forEach(function(cb) {
        cb.addEventListener('change', function() {
            var label = this.nextElementSibling ? this.nextElementSibling.nextElementSibling : null;
            if (label && label.classList.contains('expand-btn')) {
                label.textContent = this.checked ? '\u25B2 hide full message' : '\u25BC show full message';
            }
        });
    });
</script>

@endsection
