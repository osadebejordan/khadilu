@extends('layouts.app', ['title' => 'Repair Ticket #' . $repair->id])

@section('content')
<div class="dash-grid" style="grid-template-columns:1.5fr 1fr; align-items:start;">
  <!-- Left Column: Details -->
  <div class="card">
    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
      <h3>Ticket #REP-{{ str_pad($repair->id, 5, '0', STR_PAD_LEFT) }}</h3>
      <div style="display:flex; gap:8px; align-items:center;">
        @if($repair->customer_phone)
          <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $repair->customer_phone) }}?text={{ urlencode('Hello ' . $repair->customer_name . ', your repair ticket #REP-' . str_pad($repair->id, 5, '0', STR_PAD_LEFT) . ' for ' . $repair->device_model . ' is currently ' . strtoupper($repair->status) . '. - Khadilu Phone Hub') }}" target="_blank" class="btn btn-xs" style="background:#25D366; color:#fff; font-weight:bold;">📱 Notify WhatsApp</a>
        @endif
        <span class="stock-badge blue">{{ $repair->status }}</span>
      </div>
    </div>
    <div style="padding: 20px;">
      <div class="two-col mb-4" style="grid-template-columns: 1fr 1fr; gap: 16px;">
        <div>
          <div class="dim small" style="text-transform:uppercase; letter-spacing:0.06em; font-weight:700;">Customer Info</div>
          <strong class="accent-text" style="font-size:1.1rem;">{{ $repair->customer_name }}</strong>
          <div class="dim small">Phone: {{ $repair->customer_phone ?? 'N/A' }}</div>
        </div>
        <div>
          <div class="dim small" style="text-transform:uppercase; letter-spacing:0.06em; font-weight:700;">Device Model & Category</div>
          <strong style="font-size:1.1rem;">{{ $repair->device_model }}</strong>
          <div class="dim small">Category: {{ $repair->category }}</div>
        </div>
      </div>

      <div class="card-divider"></div>

      <div style="margin:16px 0;">
        <div class="dim small" style="text-transform:uppercase; letter-spacing:0.06em; font-weight:700; margin-bottom:6px;">Fault Description & Diagnostics</div>
        <div style="background:var(--surface-2); padding:14px; border-radius:var(--radius-sm); border:1px solid var(--border); font-size:0.95rem;">
          {{ $repair->issue_description }}
        </div>
      </div>

      <div class="stats-grid compact" style="margin-top:20px;">
        <div class="stat-card">
          <div class="stat-label">Estimated Cost</div>
          <div class="stat-value mono" style="font-size:1.3rem;">{{ money($repair->estimated_cost) }}</div>
        </div>
        <div class="stat-card">
          <div class="stat-label">Amount Paid</div>
          <div class="stat-value mono green-text" style="font-size:1.3rem;">{{ money($repair->amount_paid) }}</div>
        </div>
        <div class="stat-card">
          <div class="stat-label">Balance Due</div>
          @php $bal = $repair->estimated_cost - $repair->amount_paid; @endphp
          <div class="stat-value mono {{ $bal > 0 ? 'red-text' : 'green-text' }}" style="font-size:1.3rem;">{{ money($bal) }}</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Right Column: Status Update Form -->
  <div class="card">
    <div class="card-header">
      <h3>Update Status & Billing</h3>
    </div>
    <div style="padding: 20px;">
      <form method="POST" action="{{ route('repairs.status', $repair->id) }}">
        @csrf
        @method('PATCH')
        <div class="form-group mb-3">
          <label>Repair Progress Status *</label>
          <select name="status" required>
            <option value="Received" {{ $repair->status == 'Received' ? 'selected' : '' }}>Received (Intake)</option>
            <option value="In-Progress" {{ $repair->status == 'In-Progress' ? 'selected' : '' }}>In-Progress (Working on device)</option>
            <option value="Ready" {{ $repair->status == 'Ready' ? 'selected' : '' }}>Ready for Customer Pickup</option>
            <option value="Delivered" {{ $repair->status == 'Delivered' ? 'selected' : '' }}>Delivered / Handed to Customer</option>
            <option value="Cancelled" {{ $repair->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
          </select>
        </div>

        <div class="form-group mb-3">
          <label>Total Amount Paid (₦)</label>
          <input type="number" step="0.01" name="amount_paid" value="{{ $repair->amount_paid }}" min="0" class="mono">
        </div>

        <div class="form-group mb-4">
          <label>Technician Notes</label>
          <textarea name="notes" rows="3" placeholder="Parts replaced, warranty notes...">{{ $repair->notes }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary btn-full" style="height:44px; font-weight:800;">
          Save Repair Status Update →
        </button>
      </form>
    </div>
  </div>
</div>
@endsection
