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
    <div class="stat-icon"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="12" x="2" y="6" rx="2"></rect><circle cx="12" cy="12" r="2"></circle><path d="M6 12h.01M18 12h.01"></path></svg></div>
    <div class="stat-label">Gross Revenue</div>
    <div class="stat-value mono" title="{{ money($totalGrossRevenue) }}">{{ shortMoney($totalGrossRevenue) }}</div>
    <div class="stat-sub">Sales + Repairs</div>
  </div>

  <div class="stat-card">
    <div class="stat-icon amber"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"></path><path d="M12 22V12"></path><polyline points="3.29 7 12 12 20.71 7"></polyline><path d="m7.5 4.27 9 5.15"></path></svg></div>
    <div class="stat-label">Cost of Goods (COGS)</div>
    <div class="stat-value mono red-text" title="{{ money($cogs) }}">{{ shortMoney($cogs) }}</div>
    <div class="stat-sub">Purchase costs of items sold</div>
  </div>

  <div class="stat-card">
    <div class="stat-icon blue"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16v5"></path><path d="M16 14.639V21"></path><path d="M20 10.656V21"></path><path d="m22 3-8.646 8.646a.5.5 0 0 1-.708 0L9.354 8.354a.5.5 0 0 0-.707 0L2 15"></path><path d="M4 18.463V21"></path><path d="M8 14.656V21"></path></svg></div>
    <div class="stat-label">Gross Operating Profit</div>
    <div class="stat-value mono green-text" title="{{ money($grossProfit) }}">{{ shortMoney($grossProfit) }}</div>
    <div class="stat-sub">Revenue minus COGS</div>
  </div>

  <div class="stat-card">
    <div class="stat-icon"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"></path><path d="M12 18V6"></path></svg></div>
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
