@extends('layouts.app', ['title' => 'Customer Debt Ledger — ' . $customer->name])

@section('content')
<div class="dash-grid" style="grid-template-columns: 1.5fr 1fr; align-items: start;">
  <!-- Left Column: Transactions & Payment Receipts -->
  <div>
    <div class="card mb-4">
      <div class="card-header">
        <h3 style="display:flex; align-items:center; gap:8px;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="color:var(--hub-ink-muted);" aria-hidden="true"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg> Stock Outflow &amp; Purchases</h3>
      </div>
      @if($outflows->isEmpty())
        <div class="empty-state">No purchases recorded for this customer.</div>
      @else
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>Date</th>
                <th>Device / Item</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Paid</th>
                <th>Unpaid Debt</th>
              </tr>
            </thead>
            <tbody>
              @foreach($outflows as $o)
              @php $unpaid = $o->total_amount - $o->amount_paid; @endphp
              <tr>
                <td class="dim small">{{ $o->created_at->format('d M Y') }}</td>
                <td class="bold accent-text">{{ $o->product->name ?? 'Item' }}</td>
                <td><span class="pill pill-red">–{{ $o->quantity }}</span></td>
                <td class="mono">{{ money($o->total_amount) }}</td>
                <td class="mono green-text">{{ money($o->amount_paid) }}</td>
                <td class="mono {{ $unpaid > 0 ? 'red-text' : 'green-text' }}">
                  <strong>{{ money($unpaid) }}</strong>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>

    <div class="card">
      <div class="card-header">
        <h3 style="display:flex; align-items:center; gap:8px;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="color:var(--hub-ink-muted);" aria-hidden="true"><rect width="20" height="12" x="2" y="6" rx="2"></rect><circle cx="12" cy="12" r="2"></circle><path d="M6 12h.01M18 12h.01"></path></svg> Debt Payment History</h3>
      </div>
      @if($payments->isEmpty())
        <div class="empty-state">No debt payment receipts recorded yet.</div>
      @else
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>Date</th>
                <th>Amount Paid</th>
                <th>Method</th>
                <th>Logged By</th>
                <th>Notes</th>
              </tr>
            </thead>
            <tbody>
              @foreach($payments as $p)
              <tr>
                <td class="dim small">{{ $p->created_at->format('d M Y, h:i A') }}</td>
                <td class="mono green-text"><strong>{{ money($p->amount) }}</strong></td>
                <td><span class="tag">{{ $p->payment_method }}</span></td>
                <td class="dim">{{ $p->user->full_name ?? 'System' }}</td>
                <td class="dim small">{{ $p->notes ?? 'N/A' }}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  </div>

  <!-- Right Column: Account Balance Summary & Payment Form -->
  <div>
    <div class="card mb-4 text-center" style="padding: 24px;">
      <h4 class="dim" style="font-size:0.85rem; text-transform:uppercase; letter-spacing:0.06em;">Outstanding Debt Balance</h4>
      @php $bal = $customer->balance; @endphp
      <div class="mono {{ $bal > 0 ? 'red-text' : 'green-text' }}" style="font-size:2.4rem; font-weight:800; margin:10px 0;">
        {{ money($bal) }}
      </div>
      <div class="dim small">Type: {{ $customer->type }} · Phone: {{ $customer->phone ?? 'N/A' }}</div>
    </div>

    <div class="card">
      <div class="card-header">
        <h3>Record Debt Payment</h3>
      </div>
      <div style="padding: 20px;">
        <form method="POST" action="{{ route('customers.payments.store', $customer->id) }}">
          @csrf
          <div class="form-group mb-3">
            <label>Amount Paid (₦) *</label>
            <input type="number" step="0.01" name="amount" class="mono" min="0.01" required placeholder="0.00" style="font-size:1.1rem; font-weight:700; height:44px;">
          </div>

          <div class="form-group mb-3">
            <label>Payment Method *</label>
            <select name="payment_method" required>
              <option value="Cash">💵 Cash</option>
              <option value="Transfer">🏦 Bank Transfer</option>
              <option value="POS">💳 POS Terminal</option>
            </select>
          </div>

          <div class="form-group mb-4">
            <label>Notes / Receipt Reference</label>
            <input type="text" name="notes" placeholder="Transaction ID or bank reference">
          </div>

          <button type="submit" class="btn btn-primary btn-full" style="height:44px; font-weight:800;">
            Record Payment Receipt →
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
