@extends('layouts.app', ['title' => 'Financial Income Statement (P&L)'])

@section('content')
<div class="toolbar mb-4">
  <div class="toolbar-left">
    <form method="GET" action="{{ route('reports.income_statement') }}" style="display:flex; gap:12px; align-items:center;">
      <label style="font-weight:700; font-size:0.85rem; color:var(--text-dim); text-transform:uppercase;">Select Month/Year:</label>
      <select name="month" style="max-width:140px;">
        @for($m=1; $m<=12; $m++)
          <option value="{{ sprintf('%02d', $m) }}" {{ $month == sprintf('%02d', $m) ? 'selected' : '' }}>
            {{ date('F', mktime(0,0,0,$m,1)) }}
          </option>
        @endfor
      </select>
      <select name="year" style="max-width:120px;">
        @for($y=date('Y'); $y>=date('Y')-3; $y--)
          <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
        @endfor
      </select>
      <button type="submit" class="btn btn-secondary btn-sm">Generate P&L</button>
    </form>
  </div>
</div>

<div class="stats-grid mb-4">
  <div class="stat-card accent">
    <div class="stat-icon">💵</div>
    <div class="stat-label">Gross Revenue</div>
    <div class="stat-value mono" title="{{ money($totalGrossRevenue) }}">{{ shortMoney($totalGrossRevenue) }}</div>
    <div class="stat-sub">Sales + Repairs</div>
  </div>

  <div class="stat-card">
    <div class="stat-icon">📦</div>
    <div class="stat-label">Cost of Goods (COGS)</div>
    <div class="stat-value mono red-text" title="{{ money($cogs) }}">{{ shortMoney($cogs) }}</div>
    <div class="stat-sub">Purchase costs of items sold</div>
  </div>

  <div class="stat-card">
    <div class="stat-icon">📈</div>
    <div class="stat-label">Gross Operating Profit</div>
    <div class="stat-value mono green-text" title="{{ money($grossProfit) }}">{{ shortMoney($grossProfit) }}</div>
    <div class="stat-sub">Revenue minus COGS</div>
  </div>

  <div class="stat-card">
    <div class="stat-icon">🏆</div>
    <div class="stat-label">Net Operating Income</div>
    <div class="stat-value mono {{ $netOperatingIncome >= 0 ? 'green-text' : 'red-text' }}" title="{{ money($netOperatingIncome) }}">{{ shortMoney($netOperatingIncome) }}</div>
    <div class="stat-sub">Margin: {{ $operatingMarginPct }}%</div>
  </div>
</div>

<div class="card" style="max-width: 800px; margin: 0 auto;">
  <div class="card-header" style="text-align:center; display:block;">
    <h2 style="font-size:1.4rem; margin-bottom:4px;">KHADILU PHONE HUB</h2>
    <h3 style="font-size:1rem; color:var(--text-dim);">Statement of Profit and Loss (P&L)</h3>
    <div class="mono small dim">For the Period: {{ $startDate->format('01 F Y') }} — {{ $startDate->copy()->endOfMonth()->format('t F Y') }}</div>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Financial Revenue / Expense Account</th>
          <th style="text-align:right;">Amount (₦)</th>
        </tr>
      </thead>
      <tbody>
        <tr style="background:var(--surface-2);">
          <td colspan="2"><strong style="text-transform:uppercase; font-size:0.8rem; letter-spacing:0.05em; color:var(--accent);">1. Operating Revenue</strong></td>
        </tr>
        <tr>
          <td style="padding-left:28px;">Retail & Wholesale Device Sales</td>
          <td class="mono accent-text" style="text-align:right;">{{ money($salesRevenue) }}</td>
        </tr>
        <tr>
          <td style="padding-left:28px;">Device Repair & Technical Services</td>
          <td class="mono accent-text" style="text-align:right;">{{ money($repairRevenue) }}</td>
        </tr>
        <tr style="border-top:1px solid var(--border); font-weight:700;">
          <td>Total Operating Revenue</td>
          <td class="mono accent-text" style="text-align:right; font-size:1.1rem;">{{ money($totalGrossRevenue) }}</td>
        </tr>

        <tr style="background:var(--surface-2);">
          <td colspan="2"><strong style="text-transform:uppercase; font-size:0.8rem; letter-spacing:0.05em; color:var(--red);">2. Cost of Goods Sold (COGS)</strong></td>
        </tr>
        <tr>
          <td style="padding-left:28px;">Cost of Inventory Sold</td>
          <td class="mono red-text" style="text-align:right;">({{ money($cogs) }})</td>
        </tr>
        <tr style="border-top:1px solid var(--border); font-weight:700;">
          <td>Gross Profit</td>
          <td class="mono green-text" style="text-align:right; font-size:1.1rem;">{{ money($grossProfit) }}</td>
        </tr>

        <tr style="background:var(--surface-2);">
          <td colspan="2"><strong style="text-transform:uppercase; font-size:0.8rem; letter-spacing:0.05em; color:var(--yellow);">3. Operating Expenses</strong></td>
        </tr>
        @forelse($expenses as $ex)
        <tr>
          <td style="padding-left:28px;">{{ $ex->category }} Expenses</td>
          <td class="mono red-text" style="text-align:right;">({{ money($ex->total) }})</td>
        </tr>
        @empty
        <tr>
          <td style="padding-left:28px;" class="dim">No operating expenses logged for period</td>
          <td class="mono dim" style="text-align:right;">₦0.00</td>
        </tr>
        @endforelse
        <tr style="border-top:1px solid var(--border); font-weight:700;">
          <td>Total Operating Expenses</td>
          <td class="mono red-text" style="text-align:right;">({{ money($totalOperatingExpenses) }})</td>
        </tr>

        <tr style="background:var(--accent-2); font-weight:800; border-top:2px solid var(--accent);">
          <td style="font-size:1.1rem; color:var(--text);">NET OPERATING INCOME</td>
          <td class="mono {{ $netOperatingIncome >= 0 ? 'green-text' : 'red-text' }}" style="text-align:right; font-size:1.3rem;">
            {{ money($netOperatingIncome) }}
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
@endsection
