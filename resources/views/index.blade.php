@extends('log-viewer::layout')

@section('content')
<div class="page-header">
    <h1 class="page-title">Log Files</h1>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Label</th>
                    <th>Path</th>
                    <th>Size</th>
                    <th>Last Modified</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($files as $file)
                    <tr>
                        <td data-label="Label"><strong>{{ $file['label'] }}</strong></td>
                        <td data-label="Path" class="mono">{{ $file['path'] }}</td>
                        <td data-label="Size">
                            @if ($file['size'] !== false)
                                {{ number_format($file['size'] / 1024, 1) }} KB
                            @else
                                <span style="color:#94a3b8">N/A</span>
                            @endif
                        </td>
                        <td data-label="Last Modified">
                            @if ($file['modified'] !== false)
                                {{ date('Y-m-d H:i:s', $file['modified']) }}
                            @else
                                <span style="color:#94a3b8">N/A</span>
                            @endif
                        </td>
                        <td data-label="Actions">
                            <div class="btn-group">
                                <a href="{{ route('log-viewer.show', $file['key']) }}"
                                   class="btn btn-primary btn-sm">View</a>

                                <a href="{{ route('log-viewer.download', $file['key']) }}"
                                   class="btn btn-secondary btn-sm">Download</a>

                                <form method="POST"
                                      action="{{ route('log-viewer.destroy', $file['key']) }}"
                                      onsubmit="return confirm('Clear {{ addslashes($file['label']) }}? This cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Clear</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <strong>No log files configured.</strong>
                                <p>Add entries to the <code>logs</code> key in <code>config/log-viewer.php</code>.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
