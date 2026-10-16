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
    <div class="stat-icon">💰</div>
    <div class="stat-label">Total Sales Revenue</div>
    <div class="stat-value mono" title="{{ money($totalSalesRevenue) }}">{{ shortMoney($totalSalesRevenue) }}</div>
    <div class="stat-sub">{{ $totalSalesCount }} transaction items</div>
  </div>

  <div class="stat-card">
    <div class="stat-icon">📈</div>
    <div class="stat-label">Gross Sales Profit</div>
    <div class="stat-value mono green-text" title="{{ money($grossSalesProfit) }}">{{ shortMoney($grossSalesProfit) }}</div>
    <div class="stat-sub">Revenue minus Cost of Goods</div>
  </div>

  <div class="stat-card">
    <div class="stat-icon">💵</div>
    <div class="stat-label">Total Cash Collected</div>
    <div class="stat-value mono" title="{{ money($totalCashIn) }}">{{ shortMoney($totalCashIn) }}</div>
    <div class="stat-sub">Cash sales + debt repayments</div>
  </div>

  <div class="stat-card">
    <div class="stat-icon">⚖️</div>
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
            <td>💵 Cash Sales</td>
            <td class="mono bold accent-text">{{ money($cashSales) }}</td>
          </tr>
          <tr>
            <td>🏦 Bank Transfer</td>
            <td class="mono bold accent-text">{{ money($transferSales) }}</td>
          </tr>
          <tr>
            <td>💳 POS / Card Terminal</td>
            <td class="mono bold accent-text">{{ money($posSales) }}</td>
          </tr>
          <tr>
            <td>📝 Customer Debt Collected</td>
            <td class="mono bold green-text">{{ money($totalDebtCollected) }}</td>
          </tr>
          <tr>
            <td>🔧 Phone Repair Income</td>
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
