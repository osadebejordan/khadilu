@extends('layouts.app', ['title' => 'Sales History'])

@section('content')
<div class="stats-grid mb-4">
  <div class="stat-card accent">
    <div class="stat-icon">💰</div>
    <div class="stat-label">Total Selected Revenue</div>
    <div class="stat-value" title="{{ money($totalRevenue) }}">{{ shortMoney($totalRevenue) }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon">📦</div>
    <div class="stat-label">Total Cost of Goods</div>
    <div class="stat-value" title="{{ money($totalCost) }}">{{ shortMoney($totalCost) }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon">📈</div>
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
