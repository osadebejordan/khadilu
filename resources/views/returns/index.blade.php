@extends('layouts.app', ['title' => 'Process Return'])

@section('content')
<div class="toolbar mb-4">
  <div class="toolbar-left">
    <h3 style="margin:0; font-size:1.1rem;">Customer Stock Returns</h3>
  </div>
  <div class="toolbar-right">
    <button class="btn btn-primary" onclick="document.getElementById('returnModal').style.display='flex'">
      + Log Customer Return
    </button>
  </div>
</div>

<div class="card">
  @if($returns->isEmpty())
    <div class="empty-state">No stock return requests logged.</div>
  @else
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Date</th>
            <th>Product Returned</th>
            <th>Customer</th>
            <th>Qty</th>
            <th>Refund Amount</th>
            <th>Status</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($returns as $r)
          <tr>
            <td class="dim small">{{ $r->created_at->format('d M Y, h:i A') }}</td>
            <td class="bold accent-text">{{ $r->product->name ?? 'N/A' }}</td>
            <td class="dim">{{ $r->customer->name ?? 'Walk-in Customer' }}</td>
            <td><span class="pill pill-blue">{{ $r->quantity }}</span></td>
            <td class="mono"><strong>{{ money($r->refund_amount) }}</strong></td>
            <td>
              @if($r->status === 'Approved')
                <span class="stock-badge green">Approved (Restocked)</span>
              @elseif($r->status === 'Rejected')
                <span class="stock-badge red">Rejected</span>
              @else
                <span class="stock-badge yellow">Pending Review</span>
              @endif
            </td>
            <td style="text-align:right;">
              @if($r->status === 'Pending')
                <form action="{{ route('returns.status', $r->id) }}" method="POST" style="display:inline-block;">
                  @csrf
                  @method('PATCH')
                  <input type="hidden" name="status" value="Approved">
                  <button type="submit" class="btn btn-xs btn-outline">Approve & Restock</button>
                </form>
                <form action="{{ route('returns.status', $r->id) }}" method="POST" style="display:inline-block;">
                  @csrf
                  @method('PATCH')
                  <input type="hidden" name="status" value="Rejected">
                  <button type="submit" class="btn btn-xs btn-danger">Reject</button>
                </form>
              @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div style="padding:16px;">
      {{ $returns->links() }}
    </div>
  @endif
</div>

<!-- Modal: Log Return -->
<div id="returnModal" class="modal-overlay" style="display:none;" onclick="if(event.target===this)this.style.display='none'">
  <div class="modal">
    <div class="modal-header">
      <h3>Record Stock Return</h3>
      <button class="modal-close" onclick="document.getElementById('returnModal').style.display='none'">✕</button>
    </div>
    <form method="POST" action="{{ route('returns.store') }}" class="modal-form">
      @csrf
      <div class="form-group mb-3">
        <label>Product Item *</label>
        <select name="product_id" class="select2-search" data-placeholder="Search product by name or SKU..." data-allow-clear="true" required>
          <option value=""></option>
          @foreach($products as $p)
            <option value="{{ $p->id }}">{{ $p->name }} (SKU: {{ $p->sku }})</option>
          @endforeach
        </select>
      </div>

      <div class="form-group mb-3">
        <label>Customer (Optional)</label>
        <select name="customer_id" class="select2-search" data-placeholder="Walk-in / Unlinked Customer" data-allow-clear="true">
          <option value=""></option>
          @foreach($customers as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Quantity Returned *</label>
          <input type="number" name="quantity" value="1" min="1" required>
        </div>
        <div class="form-group">
          <label>Refund Amount (₦) *</label>
          <input type="number" step="0.01" name="refund_amount" value="0.00" min="0" required class="mono">
        </div>
      </div>

      <div class="form-group mb-4">
        <label>Reason / Notes</label>
        <textarea name="notes" rows="2" placeholder="e.g. Defective screen or wrong model purchased"></textarea>
      </div>

      <div class="modal-actions">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('returnModal').style.display='none'">Cancel</button>
        <button type="submit" class="btn btn-primary">Submit Return Request</button>
      </div>
    </form>
  </div>
</div>
@endsection
