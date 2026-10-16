@extends('layouts.app', ['title' => 'Dashboard'])

@section('content')
@php
  // Generate SVG sparkline background polylines for stat cards
  $maxVal = max($chartValues) ?: 1;
  $sparklinePoints = "";
  foreach($chartValues as $i => $val) {
      $x = ($i / 6) * 100;
      $y = 40 - (($val / $maxVal) * 35) - 2;
      $sparklinePoints .= "$x,$y ";
  }
  $sparkSvg = '
  <svg viewBox="0 0 100 40" preserveAspectRatio="none" style="position:absolute; bottom:0; left:0; width:100%; height:50px; opacity:0.2; z-index:0; pointer-events:none;">
    <polyline points="'.$sparklinePoints.'" fill="none" stroke="currentColor" stroke-width="2" vector-effect="non-scaling-stroke"/>
    <polygon points="0,40 '.$sparklinePoints.' 100,40" fill="currentColor" opacity="0.15"/>
  </svg>';
@endphp

<!-- Stat Cards Grid -->
<div class="stats-grid">
  <a href="{{ route('sales.history') }}" class="stat-card accent" style="text-decoration:none;">
    {!! $sparkSvg !!}
    <div style="position:relative; z-index:1;">
      <div class="stat-icon">💰</div>
      <div class="stat-label">Today's Revenue</div>
      <div class="stat-value" title="{{ money($todayRevenue) }}">{{ shortMoney($todayRevenue) }}</div>
      <div class="stat-sub">{{ $todayTxnCount }} sale{{ $todayTxnCount != 1 ? 's' : '' }} today</div>
    </div>
  </a>

  <a href="{{ route('reports.closing') }}" class="stat-card" style="text-decoration:none;">
    {!! $sparkSvg !!}
    <div style="position:relative; z-index:1;">
      <div class="stat-icon">📊</div>
      <div class="stat-label">Monthly Volume</div>
      <div class="stat-value" title="{{ money($monthRevenue) }}">{{ shortMoney($monthRevenue) }}</div>
      <div class="stat-sub">{{ date('F Y') }}</div>
    </div>
  </a>

  <a href="{{ route('inventory.index') }}" class="stat-card" style="text-decoration:none;">
    <div style="position:relative; z-index:1;">
      <div class="stat-icon">📦</div>
      <div class="stat-label">Stock Retail Value</div>
      <div class="stat-value" title="{{ money($totalSellingValue) }}">{{ shortMoney($totalSellingValue) }}</div>
      <div class="stat-sub">{{ number_format($totalStockUnits) }} units in stock</div>
    </div>
  </a>

  <a href="{{ route('customers.index') }}" class="stat-card danger" style="text-decoration:none;">
    <div style="position:relative; z-index:1;">
      <div class="stat-icon">🛑</div>
      <div class="stat-label">Customer Debts</div>
      <div class="stat-value" title="{{ money($totalDebt) }}">{{ shortMoney($totalDebt) }}</div>
      <div class="stat-sub">Outstanding Balance</div>
    </div>
  </a>

  <div class="stat-card {{ $outOfStockCount > 0 ? 'danger' : '' }}">
    <div style="position:relative; z-index:1;">
      <div class="stat-icon">⚠️</div>
      <div class="stat-label">Total Products</div>
      <div class="stat-value">{{ $totalProductsCount }}</div>
      <div class="stat-sub">{{ $outOfStockCount }} out of stock</div>
    </div>
  </div>
</div>

<!-- Main Dash Grid -->
<div class="dash-grid">
  <!-- 7-Day Chart -->
  <div class="card" style="grid-column: 1 / -1;">
    <div class="card-header">
      <h3>📈 Sales Performance (Last 7 Days)</h3>
    </div>
    <div style="padding: 20px; height: 300px; position: relative;">
      <div id="chart-loader" class="spinner-container">
        <div class="spinner"></div>
      </div>
      <canvas id="salesChart"></canvas>
    </div>
  </div>

  <!-- Analytics Doughnut Charts Row -->
  <div class="card" style="grid-column: 1 / 2;">
    <div class="card-header">
      <h3>💳 Payment Method Share</h3>
    </div>
    <div style="padding: 20px; height: 220px; position: relative;">
      <canvas id="paymentChart"></canvas>
    </div>
  </div>

  <div class="card" style="grid-column: 2 / 3;">
    <div class="card-header">
      <h3>🔧 Repair Jobs Status</h3>
    </div>
    <div style="padding: 20px; height: 220px; position: relative;">
      <canvas id="repairChart"></canvas>
    </div>
  </div>

  <!-- Recent Sales Table -->
  <div class="card">
    <div class="card-header">
      <h3>🛒 Recent Sales</h3>
      <a href="{{ route('sales.pos') }}" class="btn btn-sm btn-ghost">New Sale →</a>
    </div>
    @if($recentSales->isEmpty())
      <div class="empty-state">No sales recorded yet.</div>
    @else
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Device / Item</th>
              <th>Qty</th>
              <th>Amount</th>
              <th>Buyer</th>
              <th>When</th>
            </tr>
          </thead>
          <tbody>
            @foreach($recentSales as $r)
            <tr>
              <td class="bold accent-text">
                {{ $r->product->name ?? 'Device Item' }}
                @if(isset($r->product->quality))
                  <span class="quality-tag-inline">[{{ $r->product->quality }}]</span>
                @endif
              </td>
              <td><span class="pill pill-red">–{{ $r->quantity }}</span></td>
              <td class="mono accent-text">{{ money($r->total_amount) }}</td>
              <td class="dim">{{ $r->customer_name }}</td>
              <td class="dim small">{{ $r->created_at->diffForHumans() }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>

  <!-- Stock Alerts & Recent Inflow -->
  <div class="card">
    <div class="card-header">
      <h3>⚠️ Stock Alerts</h3>
      <a href="{{ route('inventory.index') }}" class="btn btn-sm btn-ghost">View All</a>
    </div>
    @if($lowStockProducts->isEmpty())
      <div class="empty-state ok">✓ All products are well-stocked.</div>
    @else
      <div class="alerts-list">
        @foreach($lowStockProducts as $item)
          <div class="alert-row {{ $item->current_stock == 0 ? 'out' : 'low' }}">
            <div class="alert-info">
              <div class="alert-name">
                {{ $item->name }}
                <span class="quality-tag-inline">[{{ $item->quality }}]</span>
              </div>
              <div class="alert-brand">{{ $item->brand ?? '—' }}</div>
            </div>
            <div class="alert-stock">
              <span class="stock-num {{ $item->current_stock == 0 ? 'red' : 'yellow' }}">
                {{ $item->current_stock == 0 ? 'OUT' : $item->current_stock . ' left' }}
              </span>
            </div>
            <a href="{{ route('inventory.bulk_stock') }}" class="btn btn-xs btn-outline">Restock</a>
          </div>
        @endforeach
      </div>
    @endif

    <div class="card-divider"></div>
    <div class="card-header">
      <h3>📦 Recent Stock Inflow</h3>
      <a href="{{ route('inventory.bulk_stock') }}" class="btn btn-sm btn-ghost">+ Add Stock</a>
    </div>
    @if($recentInflows->isEmpty())
      <div class="empty-state">No stock added yet.</div>
    @else
      @foreach($recentInflows as $in)
        <div class="inflow-row">
          <div class="inflow-info">
            <div class="inflow-name">
              {{ $in->product->name ?? 'Product' }} <span class="quality-tag-inline">[{{ $in->product->quality ?? 'Original' }}]</span>
            </div>
            <div class="bold small accent-text">{{ $in->product->brand ?? '—' }}</div>
            <div class="dim small">{{ $in->supplier }} · {{ $in->created_at->diffForHumans() }}</div>
          </div>
          <span class="pill pill-green">+{{ $in->quantity }}</span>
        </div>
      @endforeach
    @endif
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: {!! json_encode($chartLabels) !!},
        datasets: [{
          label: 'Daily Revenue (₦)',
          data: {!! json_encode($chartValues) !!},
          borderColor: '#38bdf8',
          backgroundColor: 'rgba(56, 189, 248, 0.12)',
          borderWidth: 3,
          tension: 0.4,
          fill: true,
          pointBackgroundColor: '#38bdf8',
          pointRadius: 4,
          pointHoverRadius: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: function(context) {
                return ' Revenue: ₦' + context.parsed.y.toLocaleString();
              }
            }
          }
        },
        animation: {
          onComplete: function() {
            const loader = document.getElementById('chart-loader');
            if (loader) {
              setTimeout(() => {
                loader.style.opacity = '0';
                setTimeout(() => loader.style.display = 'none', 300);
              }, 200);
            }
          }
        },
        scales: {
          y: {
            grid: { color: 'rgba(255,255,255,0.05)' },
            ticks: { color: '#94a3b8' }
          },
          x: {
            grid: { display: false },
            ticks: { color: '#94a3b8' }
          }
        }
      }
    });

    // Payment Method Doughnut Chart
    const payCtx = document.getElementById('paymentChart').getContext('2d');
    new Chart(payCtx, {
      type: 'doughnut',
      data: {
        labels: ['Cash', 'Bank Transfer', 'POS Terminal'],
        datasets: [{
          data: [{!! implode(',', array_values($paymentMethodsData)) !!}],
          backgroundColor: ['#10b981', '#38bdf8', '#c084fc'],
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { position: 'right', labels: { color: '#94a3b8' } }
        }
      }
    });

    // Repair Status Doughnut Chart
    const repCtx = document.getElementById('repairChart').getContext('2d');
    new Chart(repCtx, {
      type: 'doughnut',
      data: {
        labels: ['Received', 'In-Progress', 'Ready', 'Delivered'],
        datasets: [{
          data: [{!! implode(',', array_values($repairStatusData)) !!}],
          backgroundColor: ['#ca8a04', '#38bdf8', '#10b981', '#475569'],
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { position: 'right', labels: { color: '#94a3b8' } }
        }
      }
    });
  });
</script>
@endsection
