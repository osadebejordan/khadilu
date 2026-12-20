@extends('layouts.app', ['title' => 'Sales History'])

@section('content')
<div class="stats-grid mb-4">
  <div class="stat-card accent">
    <div class="stat-icon"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="12" x="2" y="6" rx="2"></rect><circle cx="12" cy="12" r="2"></circle><path d="M6 12h.01M18 12h.01"></path></svg></div>
    <div class="stat-label">Total Selected Revenue</div>
    <div class="stat-value" title="{{ money($totalRevenue) }}">{{ shortMoney($totalRevenue) }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon amber"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"></path><path d="M12 22V12"></path><polyline points="3.29 7 12 12 20.71 7"></polyline><path d="m7.5 4.27 9 5.15"></path></svg></div>
    <div class="stat-label">Total Cost of Goods</div>
    <div class="stat-value" title="{{ money($totalCost) }}">{{ shortMoney($totalCost) }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon blue"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16v5"></path><path d="M16 14.639V21"></path><path d="M20 10.656V21"></path><path d="m22 3-8.646 8.646a.5.5 0 0 1-.708 0L9.354 8.354a.5.5 0 0 0-.707 0L2 15"></path><path d="M4 18.463V21"></path><path d="M8 14.656V21"></path></svg></div>
    <div class="stat-label">Gross Profit</div>
    <div class="stat-value green-text" title="{{ money($grossProfit) }}">{{ shortMoney($grossProfit) }}</div>
  </div>
</div>

<div class="toolbar mb-4">
  <form class="filter-form" method="GET" action="{{ route('sales.history') }}" style="display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end; width:100%;">
    <div class="form-group" style="margin-bottom:0;">
      <label>From Date</label>
      <input type="date" name="start_date" value="{{ request('start_date') }}">
    </div>
    <div class="form-group" style="margin-bottom:0;">
      <label>To Date</label>
      <input type="date" name="end_date" value="{{ request('end_date') }}">
    </div>
    <div class="form-group" style="margin-bottom:0;">
      <label>Payment Method</label>
      <select name="payment_method">
        <option value="">All Payments</option>
        <option value="Cash" {{ request('payment_method') == 'Cash' ? 'selected' : '' }}>Cash</option>
        <option value="Transfer" {{ request('payment_method') == 'Transfer' ? 'selected' : '' }}>Transfer</option>
        <option value="POS" {{ request('payment_method') == 'POS' ? 'selected' : '' }}>POS</option>
      </select>
    </div>
    <div class="form-group" style="margin-bottom:0; flex:1;">
      <label>Search Customer / Item</label>
      <input type="text" name="search" placeholder="Search customer or item..." value="{{ request('search') }}">
    </div>
    <button type="submit" class="btn btn-primary btn-sm" style="height:40px;">Filter History</button>
    @if(request()->hasAny(['start_date', 'end_date', 'payment_method', 'search']))
      <a href="{{ route('sales.history') }}" class="btn btn-ghost btn-xs" style="height:40px; display:inline-flex; align-items:center;">Clear</a>
    @endif
  </form>
</div>

<div class="card">
  @if($outflows->isEmpty())
    <div class="empty-state">No sales history matching the selected filters.</div>
  @else
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Date / Time</th>
            <th>Customer</th>
            <th>Product Item</th>
            <th>Qty</th>
            <th>Selling Total</th>
            <th>Cost Price</th>
            <th>Profit</th>
            <th>Method</th>
            <th style="text-align:right;">Receipt</th>
          </tr>
        </thead>
        <tbody>
          @foreach($outflows as $outflow)
          @php $profit = $outflow->total_amount - ($outflow->cost_price * $outflow->quantity); @endphp
          <tr>
            <td class="dim small">{{ $outflow->created_at->format('d M Y, h:i A') }}</td>
            <td class="bold">
              {{ $outflow->customer_name }}
              @if($outflow->customer)
                <div class="dim small">{{ $outflow->customer->phone }}</div>
              @endif
            </td>
            <td class="bold accent-text">
              {{ $outflow->product->name ?? 'Product' }}
              @if(isset($outflow->product->quality))
                <span class="quality-tag-inline">[{{ $outflow->product->quality }}]</span>
              @endif
            </td>
            <td><span class="pill pill-red">–{{ $outflow->quantity }}</span></td>
            <td class="mono accent-text"><strong>{{ money($outflow->total_amount) }}</strong></td>
            <td class="mono dim">{{ money($outflow->cost_price * $outflow->quantity) }}</td>
            <td class="mono {{ $profit >= 0 ? 'green-text' : 'red-text' }}">
              <strong>{{ money($profit) }}</strong>
            </td>
            <td><span class="tag">{{ $outflow->payment_method }}</span></td>
            <td style="text-align:right;">
              @if($outflow->transaction_id)
                <a href="{{ route('sales.receipt', $outflow->transaction_id) }}" class="btn btn-xs btn-outline" target="_blank">Receipt 🖨</a>
              @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div style="padding:16px;">
      {{ $outflows->links() }}
    </div>
  @endif
</div>
@endsection
