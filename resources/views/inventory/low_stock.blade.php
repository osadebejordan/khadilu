@extends('layouts.app', ['title' => 'Low Stock Report'])

@section('content')
<div class="card mb-4">
  <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
    <h3>Products Running Low or Out of Stock</h3>
    <a href="{{ route('inventory.bulk_stock') }}" class="btn btn-primary">+ Restock Products</a>
  </div>
  @if($products->isEmpty())
    <div class="empty-state ok">✓ Excellent! All inventory items are well-stocked.</div>
  @else
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>SKU</th>
            <th>Device Model</th>
            <th>Category</th>
            <th>Current Stock</th>
            <th>Threshold</th>
            <th>Selling Price</th>
            <th style="text-align:right;">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($products as $product)
          <tr>
            <td class="mono small dim">{{ $product->sku }}</td>
            <td class="bold accent-text">
              {{ $product->name }} <span class="quality-tag-inline">[{{ $product->quality }}]</span>
            </td>
            <td><span class="tag">{{ $product->category }}</span></td>
            <td>
              @if($product->current_stock == 0)
                <span class="stock-badge red">OUT OF STOCK (0)</span>
              @else
                <span class="stock-badge yellow">{{ $product->current_stock }} remaining</span>
              @endif
            </td>
            <td class="mono dim">{{ $product->low_stock_threshold }}</td>
            <td class="mono accent-text">{{ money($product->selling_price) }}</td>
            <td style="text-align:right;">
              <a href="{{ route('inventory.bulk_stock') }}" class="btn btn-xs btn-outline">Quick Restock</a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div style="padding:16px;">
      {{ $products->links() }}
    </div>
  @endif
</div>
@endsection
