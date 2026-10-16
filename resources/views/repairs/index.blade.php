@extends('layouts.app', ['title' => 'Repairs Management'])

@section('content')
<div class="toolbar mb-4">
  <div class="toolbar-left">
    <form class="filter-group" method="GET" action="{{ route('repairs.index') }}">
      <div class="search-box-wrapper">
        <input type="text" name="search" placeholder="Search customer, device model, fault..." value="{{ request('search') }}" class="{{ request('search') ? 'filter-active' : '' }}">
        <button type="submit" class="btn btn-primary btn-sm">Search</button>
      </div>

      <div class="filter-selects">
        <select name="status" onchange="this.form.submit()" class="select2-filter {{ request('status') ? 'filter-active' : '' }}">
          <option value="">— All Statuses —</option>
          <option value="Received" {{ request('status') == 'Received' ? 'selected' : '' }}>Received</option>
          <option value="In-Progress" {{ request('status') == 'In-Progress' ? 'selected' : '' }}>In-Progress</option>
          <option value="Ready" {{ request('status') == 'Ready' ? 'selected' : '' }}>Ready for Pickup</option>
          <option value="Delivered" {{ request('status') == 'Delivered' ? 'selected' : '' }}>Delivered</option>
          <option value="Cancelled" {{ request('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
      </div>

      @if(request()->hasAny(['search', 'status']))
        <a href="{{ route('repairs.index') }}" class="btn btn-ghost btn-xs">Clear</a>
      @endif
    </form>
  </div>

  <div class="toolbar-right">
    <button class="btn btn-primary" onclick="document.getElementById('newRepairModal').style.display='flex'">
      + Log Repair Ticket
    </button>
  </div>
</div>

<div class="card">
  @if($repairs->isEmpty())
    <div class="empty-state">No device repair jobs recorded.</div>
  @else
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Ticket #</th>
            <th>Customer</th>
            <th>Device Model</th>
            <th>Issue / Fault</th>
            <th>Est. Cost</th>
            <th>Paid</th>
            <th>Status</th>
            <th style="text-align:right;">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($repairs as $repair)
          <tr>
            <td class="mono small dim">#REP-{{ str_pad($repair->id, 5, '0', STR_PAD_LEFT) }}</td>
            <td class="bold accent-text">
              {{ $repair->customer_name }}
              <div class="dim small">{{ $repair->customer_phone ?? 'No phone' }}</div>
            </td>
            <td class="bold">{{ $repair->device_model }}</td>
            <td class="small dim">{{ Str::limit($repair->issue_description, 45) }}</td>
            <td class="mono">{{ money($repair->estimated_cost) }}</td>
            <td class="mono green-text">{{ money($repair->amount_paid) }}</td>
            <td>
              @php
                $statusBadges = [
                  'Received' => 'stock-badge yellow',
                  'In-Progress' => 'stock-badge blue',
                  'Ready' => 'stock-badge green',
                  'Delivered' => 'tag',
                  'Cancelled' => 'stock-badge red',
                ];
              @endphp
              <span class="{{ $statusBadges[$repair->status] ?? 'tag' }}">
                {{ $repair->status }}
              </span>
            </td>
            <td style="text-align:right;">
              <a href="{{ route('repairs.show', $repair->id) }}" class="btn btn-xs btn-outline">Manage Ticket →</a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div style="padding:16px;">
      {{ $repairs->links() }}
    </div>
  @endif
</div>

<!-- Modal: Log Repair -->
<div id="newRepairModal" class="modal-overlay" style="display:none;" onclick="if(event.target===this)this.style.display='none'">
  <div class="modal">
    <div class="modal-header">
      <h3>Log Device Repair Ticket</h3>
      <button class="modal-close" onclick="document.getElementById('newRepairModal').style.display='none'">✕</button>
    </div>
    <form method="POST" action="{{ route('repairs.store') }}" class="modal-form">
      @csrf
      <div class="form-row">
        <div class="form-group">
          <label>Customer Name *</label>
          <input type="text" name="customer_name" required placeholder="Full Name">
        </div>
        <div class="form-group">
          <label>Customer Phone</label>
          <input type="text" name="customer_phone" placeholder="08012345678">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Device Brand & Model *</label>
          <input type="text" name="device_model" required placeholder="e.g. Samsung Galaxy S21">
        </div>
        <div class="form-group">
          <label>Category *</label>
          <input type="text" name="category" value="Screen Replacement" required>
        </div>
      </div>

      <div class="form-group mb-3">
        <label>Issue Description *</label>
        <textarea name="issue_description" rows="3" required placeholder="Describe the fault, crack, battery issue, or diagnostic details..."></textarea>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Estimated Repair Cost (₦)</label>
          <input type="number" step="0.01" name="estimated_cost" value="0.00" min="0">
        </div>
        <div class="form-group">
          <label>Advance Deposit Paid (₦)</label>
          <input type="number" step="0.01" name="amount_paid" value="0.00" min="0">
        </div>
      </div>

      <div class="modal-actions">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('newRepairModal').style.display='none'">Cancel</button>
        <button type="submit" class="btn btn-primary">Create Repair Ticket</button>
      </div>
    </form>
  </div>
</div>
@endsection
