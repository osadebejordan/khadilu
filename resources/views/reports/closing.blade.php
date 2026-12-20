@extends('layouts.app', ['title' => 'Daily Closing Report — ' . $targetDate->format('d M Y')])

@section('content')
<div class="toolbar mb-4">
  <div class="toolbar-left">
    <form method="GET" action="{{ route('reports.closing') }}" style="display:flex; gap:12px; align-items:center;">
      <label style="font-weight:700; font-size:0.85rem; color:var(--text-dim); text-transform:uppercase;">Select Report Date:</label>
      <input type="date" name="date" value="{{ $targetDate->toDateString() }}" style="max-width:180px;">
      <button type="submit" class="btn btn-secondary btn-sm">Generate Report</button>
    </form>
  </div>
</div>

<div class="stats-grid mb-4">
  <div class="stat-card accent">
    <div class="stat-icon"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="12" x="2" y="6" rx="2"></rect><circle cx="12" cy="12" r="2"></circle><path d="M6 12h.01M18 12h.01"></path></svg></div>
    <div class="stat-label">Total Sales Revenue</div>
    <div class="stat-value mono" title="{{ money($totalSalesRevenue) }}">{{ shortMoney($totalSalesRevenue) }}</div>
    <div class="stat-sub">{{ $totalSalesCount }} transaction items</div>
  </div>

  <div class="stat-card">
    <div class="stat-icon blue"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16v5"></path><path d="M16 14.639V21"></path><path d="M20 10.656V21"></path><path d="m22 3-8.646 8.646a.5.5 0 0 1-.708 0L9.354 8.354a.5.5 0 0 0-.707 0L2 15"></path><path d="M4 18.463V21"></path><path d="M8 14.656V21"></path></svg></div>
    <div class="stat-label">Gross Sales Profit</div>
    <div class="stat-value mono green-text" title="{{ money($grossSalesProfit) }}">{{ shortMoney($grossSalesProfit) }}</div>
    <div class="stat-sub">Revenue minus Cost of Goods</div>
  </div>

  <div class="stat-card">
    <div class="stat-icon amber"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"></path><path d="M12 18V6"></path></svg></div>
    <div class="stat-label">Total Cash Collected</div>
    <div class="stat-value mono" title="{{ money($totalCashIn) }}">{{ shortMoney($totalCashIn) }}</div>
    <div class="stat-sub">Cash sales + debt repayments</div>
  </div>

  <div class="stat-card">
    <div class="stat-icon"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2"></path></svg></div>
    <div class="stat-label">Net Daily Profit</div>
    <div class="stat-value mono {{ $netProfit >= 0 ? 'green-text' : 'red-text' }}" title="{{ money($netProfit) }}">{{ shortMoney($netProfit) }}</div>
    <div class="stat-sub">Gross Profit minus Expenses ({{ money($totalExpenses) }})</div>
  </div>
</div>

<div class="dash-grid" style="grid-template-columns: 1fr 1fr; align-items: start;">
  <!-- Payment Method Breakdown -->
  <div class="card">
    <div class="card-header">
      <h3>Sales Breakdown by Payment Method</h3>
    </div>
    <div class="table-wrap">
      <table class="data-table">
        <tbody>
          <tr>
            <td>Cash Sales</td>
            <td class="mono bold accent-text">{{ money($cashSales) }}</td>
          </tr>
          <tr>
            <td>Bank Transfer</td>
            <td class="mono bold accent-text">{{ money($transferSales) }}</td>
          </tr>
          <tr>
            <td>POS / Card Terminal</td>
            <td class="mono bold accent-text">{{ money($posSales) }}</td>
          </tr>
          <tr>
            <td>Customer Debt Collected</td>
            <td class="mono bold green-text">{{ money($totalDebtCollected) }}</td>
          </tr>
          <tr>
            <td>Phone Repair Income</td>
            <td class="mono bold accent-text">{{ money($totalRepairIncome) }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Expenses Breakdown -->
  <div class="card">
    <div class="card-header">
      <h3>Daily Business Expenses</h3>
    </div>
    @if($expenses->isEmpty())
      <div class="empty-state">No business expenses logged for this date.</div>
    @else
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Category</th>
              <th>Description</th>
              <th>Amount</th>
            </tr>
          </thead>
          <tbody>
            @foreach($expenses as $ex)
            <tr>
              <td><span class="tag">{{ $ex->category }}</span></td>
              <td class="dim">{{ $ex->description ?? 'N/A' }}</td>
              <td class="mono red-text"><strong>{{ money($ex->amount) }}</strong></td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
</div>
@endsection
