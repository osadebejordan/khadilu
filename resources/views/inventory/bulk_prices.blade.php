@extends('layouts.app', ['title' => 'Bulk Pricing'])

@section('content')
<div class="card">
  <div class="card-header">
    <h3>Bulk Product Price Editor</h3>
  </div>
  <div style="padding: 20px;">
    <form method="POST" action="{{ route('inventory.bulk_prices.update') }}">
      @csrf
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>SKU</th>
              <th>Device Model</th>
              <th>Category</th>
              <th>Cost Price (₦)</th>
              <th>Selling Price (₦)</th>
            </tr>
          </thead>
          <tbody>
            @foreach($products as $index => $product)
            <tr>
              <td class="mono small dim">{{ $product->sku }}</td>
              <td class="bold accent-text">
                {{ $product->name }} <span class="quality-tag-inline">[{{ $product->quality }}]</span>
              </td>
              <td><span class="tag">{{ $product->category }}</span></td>
              <td>
                <input type="hidden" name="prices[{{ $index }}][product_id]" value="{{ $product->id }}">
                <input type="number" step="0.01" name="prices[{{ $index }}][cost_price]" value="{{ $product->cost_price }}" class="mono" style="max-width:140px; height:36px;">
              </td>
              <td>
                <input type="number" step="0.01" name="prices[{{ $index }}][selling_price]" value="{{ $product->selling_price }}" required class="mono bold" style="max-width:140px; height:36px;">
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div style="text-align:right; margin-top:20px;">
        <button type="submit" class="btn btn-primary" style="padding:12px 28px; font-weight:800;">
          Save All Price Changes →
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
