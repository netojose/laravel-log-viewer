<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Viewer</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 14px;
            background: #f4f6f9;
            color: #333;
            min-height: 100vh;
        }

        /* ── Nav ────────────────────────────────────────────────── */
        .navbar {
            background: #1e293b;
            color: #f1f5f9;
            padding: 0 24px;
            height: 52px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 2px 4px rgba(0,0,0,.25);
        }
        .navbar-brand {
            font-size: 16px;
            font-weight: 700;
            color: #f1f5f9;
            text-decoration: none;
            letter-spacing: .5px;
        }
        .navbar-brand span { color: #38bdf8; }

        /* ── Layout ─────────────────────────────────────────────── */
        .page { max-width: 1200px; margin: 0 auto; padding: 28px 20px; }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }
        .page-title {
            font-size: 20px;
            font-weight: 700;
            color: #1e293b;
        }

        /* ── Card ────────────────────────────────────────────────── */
        .card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(0,0,0,.08);
            overflow: hidden;
        }

        /* ── Alerts ──────────────────────────────────────────────── */
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-size: 13px;
        }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-error   { background: #fee2e2; color: #991b1b; }

        /* ── Table ───────────────────────────────────────────────── */
        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px 14px;
            text-align: left;
            border-bottom: 1px solid #e8ecf0;
        }
        th {
            background: #f8fafc;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #64748b;
            white-space: nowrap;
        }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f8fafc; }

        /* ── Badges ──────────────────────────────────────────────── */
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
        }
        .badge-EMERGENCY { background: #581c87; color: #fff; }
        .badge-ALERT     { background: #7c3aed; color: #fff; }
        .badge-CRITICAL  { background: #dc2626; color: #fff; }
        .badge-ERROR     { background: #ef4444; color: #fff; }
        .badge-WARNING   { background: #f59e0b; color: #fff; }
        .badge-NOTICE    { background: #0ea5e9; color: #fff; }
        .badge-INFO      { background: #3b82f6; color: #fff; }
        .badge-DEBUG     { background: #6b7280; color: #fff; }
        .badge-UNKNOWN   { background: #d1d5db; color: #374151; }

        /* ── Buttons ─────────────────────────────────────────────── */
        .btn {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            line-height: 1.4;
            white-space: nowrap;
            transition: opacity .15s;
        }
        .btn:hover { opacity: .85; }
        .btn-primary   { background: #3b82f6; color: #fff; border-color: #3b82f6; }
        .btn-secondary { background: #fff; color: #374151; border-color: #d1d5db; }
        .btn-danger    { background: #ef4444; color: #fff; border-color: #ef4444; }
        .btn-sm        { padding: 4px 10px; font-size: 12px; }

        .btn-group { display: flex; gap: 6px; align-items: center; flex-wrap: wrap; }

        /* ── Level filter tabs ───────────────────────────────────── */
        .level-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 16px;
        }
        .level-filter {
            display: inline-block;
            padding: 5px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            border: 2px solid transparent;
            transition: opacity .15s;
        }
        .level-filter:hover { opacity: .8; }
        .level-filter.active { border-color: #1e293b; box-shadow: 0 0 0 1px #1e293b; }
        .level-filter-ALL   { background: #1e293b; color: #fff; }

        /* ── Pagination ──────────────────────────────────────────── */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 4px;
            padding: 16px;
        }
        .page-link {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            color: #374151;
            border: 1px solid #d1d5db;
            background: #fff;
            transition: background .1s;
        }
        .page-link:hover { background: #f1f5f9; }
        .page-link.active { background: #3b82f6; color: #fff; border-color: #3b82f6; }
        .page-link.disabled { opacity: .4; pointer-events: none; }

        /* ── Message cell ────────────────────────────────────────── */
        .msg-short { white-space: pre-wrap; word-break: break-word; }

        .msg-toggle {
            display: none;
        }
        .msg-full {
            display: none;
            white-space: pre-wrap;
            word-break: break-word;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 8px 10px;
            margin-top: 6px;
            font-size: 12px;
            font-family: "SFMono-Regular", Consolas, monospace;
        }
        .msg-toggle:checked + .msg-full { display: block; }

        label.expand-btn {
            display: inline-block;
            margin-top: 4px;
            font-size: 11px;
            color: #3b82f6;
            cursor: pointer;
            user-select: none;
        }

        /* ── Empty state ─────────────────────────────────────────── */
        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: #94a3b8;
        }
        .empty-state p { margin-top: 8px; font-size: 13px; }

        /* ── Back link ───────────────────────────────────────────── */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 13px;
            color: #3b82f6;
            text-decoration: none;
            margin-bottom: 12px;
        }
        .back-link:hover { text-decoration: underline; }

        /* ── Mono ─────────────────────────────────────────────────── */
        .mono {
            font-family: "SFMono-Regular", Consolas, "Liberation Mono", monospace;
            font-size: 12px;
        }

        /* ── Responsive / Mobile ─────────────────────────────────── */
        @media (max-width: 640px) {
            .page { padding: 14px 12px; }
            .page-title { font-size: 17px; }
            .navbar { padding: 0 14px; }
            .back-link { font-size: 14px; }

            /* Larger touch targets */
            .btn {
                min-height: 40px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            .btn-sm { padding: 7px 12px; font-size: 12px; }
            .level-filter { padding: 8px 14px; font-size: 12px; }
            .page-link {
                padding: 8px 11px;
                min-height: 40px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            /* ── Stacked-card table layout ── */
            .table-wrap table thead { display: none; }

            .table-wrap table tr {
                display: block;
                padding: 12px 14px;
                border-bottom: 1px solid #e8ecf0;
            }
            .table-wrap table tbody tr:last-child { border-bottom: none; }
            .table-wrap table tr:hover td { background: inherit; }

            .table-wrap table td {
                display: flex;
                align-items: flex-start;
                gap: 8px;
                padding: 4px 0;
                border-bottom: none;
                font-size: 13px;
                line-height: 1.5;
            }
            .table-wrap table td::before {
                content: attr(data-label);
                font-weight: 600;
                color: #64748b;
                font-size: 11px;
                text-transform: uppercase;
                letter-spacing: .5px;
                min-width: 90px;
                flex-shrink: 0;
                padding-top: 2px;
            }

            /* Hide low-value columns on small screens */
            .table-wrap table td[data-label="Path"],
            .table-wrap table td[data-label="Channel"] { display: none; }

            /* Actions cell: separate with a divider */
            .table-wrap table td[data-label="Actions"] {
                padding-top: 10px;
                margin-top: 6px;
                border-top: 1px dashed #e2e8f0;
            }
            .table-wrap table td[data-label="Actions"]::before { display: none; }
            .table-wrap table td[data-label="Actions"] .btn-group { flex-wrap: wrap; }

            /* Pagination wraps */
            .pagination { flex-wrap: wrap; padding: 12px 8px; }

            /* Empty state tighter on mobile */
            .empty-state { padding: 32px 16px; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="{{ route('log-viewer.index') }}" class="navbar-brand">
        <span>&#9776;</span> Log Viewer
    </a>
</nav>

<main class="page">

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @yield('content')

</main>

</body>
</html>
