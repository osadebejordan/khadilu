@extends('layouts.app', ['title' => 'Audit Log'])

@section('content')
<div class="toolbar mb-4">
  <div class="toolbar-left">
    <form class="filter-group" method="GET" action="{{ route('audit.index') }}">
      <div class="search-box-wrapper">
        <input type="text" name="search" placeholder="Search action, details, user..." value="{{ request('search') }}" class="{{ request('search') ? 'filter-active' : '' }}">
        <button type="submit" class="btn btn-primary btn-sm">Search</button>
      </div>
      @if(request('search'))
        <a href="{{ route('audit.index') }}" class="btn btn-ghost btn-xs">Clear</a>
      @endif
    </form>
  </div>
</div>

<div class="card">
  @if($logs->isEmpty())
    <div class="empty-state">No audit logs recorded.</div>
  @else
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Timestamp</th>
            <th>User</th>
            <th>Action</th>
            <th>Table / Record</th>
            <th>Details</th>
            <th>IP Address</th>
          </tr>
        </thead>
        <tbody>
          @foreach($logs as $log)
          <tr>
            <td class="dim small">{{ $log->created_at->format('d M Y, h:i A') }}</td>
            <td class="bold accent-text">{{ $log->user->full_name ?? 'System' }}</td>
            <td><span class="tag">{{ $log->action }}</span></td>
            <td>
              @if($log->table_name)
                <code class="small">{{ $log->table_name }} #{{ $log->record_id }}</code>
              @else
                <span class="dim">—</span>
              @endif
            </td>
            <td class="small dim">{{ $log->details ?? 'N/A' }}</td>
            <td><code class="mono small dim">{{ $log->ip_address }}</code></td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div style="padding:16px;">
      {{ $logs->links() }}
    </div>
  @endif
</div>
@endsection
