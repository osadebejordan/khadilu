@extends('layouts.app', ['title' => 'Stock Valuation'])

@section('content')
<div class="stats-grid mb-4">
  <div class="stat-card">
    <div class="stat-icon amber"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.97 12.92A2 2 0 0 0 2 14.63v3.24a2 2 0 0 0 .97 1.71l3 1.8a2 2 0 0 0 2.06 0L12 19v-5.5l-5-3z"></path><path d="m7 16.5-4.74-2.85"></path><path d="m7 16.5 5-3"></path><path d="M7 16.5v5.17"></path><path d="M12 13.5V19l3.97 2.38a2 2 0 0 0 2.06 0l3-1.8a2 2 0 0 0 .97-1.71v-3.24a2 2 0 0 0-.97-1.71L17 10.5z"></path><path d="m17 16.5-5-3"></path><path d="m17 16.5 4.74-2.85"></path><path d="M17 16.5v5.17"></path><path d="M7.97 4.42A2 2 0 0 0 7 6.13v4.37l5 3 5-3V6.13a2 2 0 0 0-.97-1.71l-3-1.8a2 2 0 0 0-2.06 0z"></path><path d="M12 8 7.26 5.15"></path><path d="m12 8 4.74-2.85"></path><path d="M12 13.5V8"></path></svg></div>
    <div class="stat-label">Total Cost Valuation</div>
    <div class="stat-value mono" title="{{ money($totalCostValue) }}">{{ shortMoney($totalCostValue) }}</div>
    <div class="stat-sub">Sum of (Cost Price × Stock)</div>
  </div>

  <div class="stat-card accent">
    <div class="stat-icon"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="12" x="2" y="6" rx="2"></rect><circle cx="12" cy="12" r="2"></circle><path d="M6 12h.01M18 12h.01"></path></svg></div>
    <div class="stat-label">Total Retail Valuation</div>
    <div class="stat-value mono" title="{{ money($totalSellingValue) }}">{{ shortMoney($totalSellingValue) }}</div>
    <div class="stat-sub">Sum of (Selling Price × Stock)</div>
  </div>

  <div class="stat-card">
    <div class="stat-icon blue"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16v5"></path><path d="M16 14.639V21"></path><path d="M20 10.656V21"></path><path d="m22 3-8.646 8.646a.5.5 0 0 1-.708 0L9.354 8.354a.5.5 0 0 0-.707 0L2 15"></path><path d="M4 18.463V21"></path><path d="M8 14.656V21"></path></svg></div>
    <div class="stat-label">Potential Gross Margin</div>
    <div class="stat-value mono green-text" title="{{ money($potentialProfit) }}">{{ shortMoney($potentialProfit) }}</div>
    <div class="stat-sub">Retail Value minus Cost Value</div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h3>Inventory Valuation by Category</h3>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Category Name</th>
          <th>Total Units in Stock</th>
          <th>Estimated Retail Value</th>
        </tr>
      </thead>
      <tbody>
        @foreach($categoryStats as $stat)
        <tr>
          <td class="bold accent-text">{{ $stat->category }}</td>
          <td><span class="pill pill-blue">{{ number_format($stat->total_qty) }} units</span></td>
          <td class="mono"><strong>{{ money($stat->category_value) }}</strong></td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
