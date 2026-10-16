@extends('layouts.app', ['title' => 'Stock Valuation'])

@section('content')
<div class="stats-grid mb-4">
  <div class="stat-card">
    <div class="stat-icon">📦</div>
    <div class="stat-label">Total Cost Valuation</div>
    <div class="stat-value mono" title="{{ money($totalCostValue) }}">{{ shortMoney($totalCostValue) }}</div>
    <div class="stat-sub">Sum of (Cost Price × Stock)</div>
  </div>

  <div class="stat-card accent">
    <div class="stat-icon">💰</div>
    <div class="stat-label">Total Retail Valuation</div>
    <div class="stat-value mono" title="{{ money($totalSellingValue) }}">{{ shortMoney($totalSellingValue) }}</div>
    <div class="stat-sub">Sum of (Selling Price × Stock)</div>
  </div>

  <div class="stat-card">
    <div class="stat-icon">📈</div>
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
