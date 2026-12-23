@extends('layouts.app', ['title' => 'Inventory'])

@section('content')
<div class="toolbar">
  <div class="toolbar-left">
    <form class="filter-group" method="GET" action="{{ route('inventory.index') }}">
      <input type="hidden" name="stock_status" value="{{ request('stock_status', 'all') }}">
      <div class="search-box-wrapper">
        <input type="text" name="search" placeholder="Search model, SKU, brand..." value="{{ request('search') }}" class="{{ request('search') ? 'filter-active' : '' }}">
        <button type="submit" class="btn btn-primary btn-sm">Search</button>
      </div>

      <div class="filter-selects">
        <select name="category" onchange="this.form.submit()" class="select2-filter {{ request('category') ? 'filter-active' : '' }}">
          <option value="">— Category —</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->name }}" {{ request('category') == $cat->name ? 'selected' : '' }}>{{ $cat->name }}</option>
          @endforeach
        </select>

        <select name="quality" onchange="this.form.submit()" class="select2-filter {{ request('quality') ? 'filter-active' : '' }}">
          <option value="">— Quality —</option>
          @foreach($qualities as $q)
            <option value="{{ $q->name }}" {{ request('quality') == $q->name ? 'selected' : '' }}>{{ $q->name }}</option>
          @endforeach
        </select>
      </div>

      @if(request()->hasAny(['search', 'category', 'quality', 'stock_status']))
        <a href="{{ route('inventory.index') }}" class="btn btn-ghost btn-xs">Clear Filters</a>
      @endif
    </form>
  </div>

  <div class="toolbar-right">
    <div class="filter-tabs">
      <a href="{{ route('inventory.index', array_merge(request()->query(), ['stock_status' => 'all'])) }}" class="filter-tab {{ request('stock_status', 'all') === 'all' ? 'active' : '' }}">All</a>
      <a href="{{ route('inventory.index', array_merge(request()->query(), ['stock_status' => 'low'])) }}" class="filter-tab yellow {{ request('stock_status') === 'low' ? 'active' : '' }}">Low Stock</a>
      <a href="{{ route('inventory.index', array_merge(request()->query(), ['stock_status' => 'out'])) }}" class="filter-tab red {{ request('stock_status') === 'out' ? 'active' : '' }}">Out</a>
    </div>

    @if(auth()->user()->isAdmin())
      <a href="{{ route('inventory.analyze') }}" class="btn btn-outline"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16v5"></path><path d="M16 14.639V21"></path><path d="M20 10.656V21"></path><path d="m22 3-8.646 8.646a.5.5 0 0 1-.708 0L9.354 8.354a.5.5 0 0 0-.707 0L2 15"></path><path d="M4 18.463V21"></path><path d="M8 14.656V21"></path></svg> Stock Valuation</a>
      <button class="btn btn-primary" onclick="document.getElementById('addProductModal').style.display='flex'">Register Device</button>
    @endif
  </div>
</div>

<div class="card">
  @if($products->isEmpty())
    <div class="empty-state">
      <p>No devices or parts found in this sector.</p>
      @if(auth()->user()->isAdmin())
        <button class="btn btn-sm btn-primary" onclick="document.getElementById('addProductModal').style.display='flex'">Register New Item</button>
      @endif
    </div>
  @else
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>SKU</th>
            <th>Device Model</th>
            <th>Manufacturer</th>
            <th>Compatibility</th>
            <th>Category</th>
            <th>Quality</th>
            <th>Stock</th>
            @if(auth()->user()->role !== 'staff')
              <th>Cost Price</th>
            @endif
            <th>Selling Price</th>
            @if(auth()->user()->role !== 'staff')
              <th>Margin</th>
            @endif
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($products as $product)
          @php
            $stockClass = $product->current_stock == 0 ? 'red' : ($product->is_low_stock ? 'yellow' : 'green');
          @endphp
          <tr>
            <td class="mono small dim">{{ $product->sku }}</td>
            <td class="bold accent-text">
              {{ $product->name }} <span class="quality-tag-inline">[{{ $product->quality }}]</span>
            </td>
            <td class="dim">{{ $product->brand ?? 'Generic' }}</td>
            <td class="small dim" style="max-width:140px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="{{ $product->compatible_models }}">
              {{ $product->compatible_models ?? '—' }}
            </td>
            <td><span class="tag">{{ $product->category }}</span></td>
            <td><span class="pill pill-green" style="font-size:0.7rem">{{ $product->quality }}</span></td>
            <td>
              <span class="stock-badge {{ $stockClass }}">
                {{ $product->current_stock == 0 ? 'OUT' : $product->current_stock }}
              </span>
            </td>
            @if(auth()->user()->role !== 'staff')
              <td class="mono">{{ money($product->cost_price) }}</td>
            @endif
            <td class="mono accent-text"><strong>{{ money($product->selling_price) }}</strong></td>
            @if(auth()->user()->role !== 'staff')
              <td class="mono {{ $product->margin_amount >= 0 ? 'green-text' : 'red-text' }}">
                {{ money($product->margin_amount) }} <span class="dim small">({{ $product->margin_percentage }}%)</span>
              </td>
            @endif
            <td style="text-align:right;">
              <div class="action-btns" style="justify-content:flex-end;">
                @if(auth()->user()->isAdmin())
                  <button class="btn btn-xs btn-ghost" onclick='openEditModal({{ json_encode($product) }})'>Edit</button>
                @endif
                <a href="{{ route('inventory.barcode', $product->id) }}" class="btn btn-xs btn-outline" target="_blank" title="Print Barcode Tag">🏷 Barcode</a>
                <a href="{{ route('inventory.bulk_stock') }}" class="btn btn-xs btn-ghost">+ Stock</a>
                @if(auth()->user()->isAdmin())
                  <form action="{{ route('inventory.destroy', $product->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Archive {{ addslashes($product->name) }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-xs btn-danger">Archive</button>
                  </form>
                @endif
              </div>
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

@if(auth()->user()->isAdmin())
<!-- Modal: Add Product -->
<div id="addProductModal" class="modal-overlay" style="display:none;" onclick="if(event.target===this)this.style.display='none'">
  <div class="modal">
    <div class="modal-header">
      <h3>Register New Device Model</h3>
      <button class="modal-close" onclick="document.getElementById('addProductModal').style.display='none'">✕</button>
    </div>
    <form method="POST" action="{{ route('inventory.store') }}" class="modal-form">
      @csrf
      <div class="form-row">
        <div class="form-group">
          <label>Device Model *</label>
          <input type="text" name="name" placeholder="e.g. iPhone 15 Pro Max" required>
        </div>
        <div class="form-group">
          <label>Manufacturer</label>
          <input type="text" name="brand" placeholder="e.g. Apple, Samsung">
        </div>
      </div>

      <div class="form-group">
        <label>Compatible Models</label>
        <input type="text" name="compatible_models" placeholder="e.g. Fits iPhone X, XS, XR">
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Category</label>
          <select name="category" class="select2-search" required>
            @foreach($categories as $cat)
              <option value="{{ $cat->name }}">{{ $cat->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label>Variant / Quality</label>
          <select name="quality" class="select2-search" required>
            @foreach($qualities as $q)
              <option value="{{ $q->name }}">{{ $q->name }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Initial Stock *</label>
          <input type="number" name="current_stock" value="0" min="0" required>
        </div>
        <div class="form-group">
          <label>SKU / IMEI / Serial</label>
          <input type="text" name="sku" placeholder="Auto-generated if empty">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Cost Price (₦) *</label>
          <input type="number" step="0.01" name="cost_price" value="0.00" min="0" required>
        </div>
        <div class="form-group">
          <label>Selling Price (₦) *</label>
          <input type="number" step="0.01" name="selling_price" value="0.00" min="0" required>
        </div>
      </div>

      <div class="form-group">
        <label>Low Stock Alert Threshold</label>
        <input type="number" name="low_stock_threshold" value="3" min="1" required>
        <span class="form-hint">Alert when stock falls to this number</span>
      </div>

      <div class="modal-actions">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('addProductModal').style.display='none'">Cancel</button>
        <button type="submit" class="btn btn-primary">Register Device</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal: Edit Product -->
<div id="editProductModal" class="modal-overlay" style="display:none;" onclick="if(event.target===this)this.style.display='none'">
  <div class="modal">
    <div class="modal-header">
      <h3>Edit Device Model</h3>
      <button class="modal-close" onclick="document.getElementById('editProductModal').style.display='none'">✕</button>
    </div>
    <form id="editProductForm" method="POST" class="modal-form">
      @csrf
      @method('PUT')
      <div class="form-row">
        <div class="form-group">
          <label>Device Model *</label>
          <input type="text" id="edit_name" name="name" required>
        </div>
        <div class="form-group">
          <label>Manufacturer</label>
          <input type="text" id="edit_brand" name="brand">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Category</label>
          <select id="edit_category" name="category" class="select2-search" required>
            @foreach($categories as $cat)
              <option value="{{ $cat->name }}">{{ $cat->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label>Quality Grade</label>
          <select id="edit_quality" name="quality" class="select2-search" required>
            @foreach($qualities as $q)
              <option value="{{ $q->name }}">{{ $q->name }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Cost Price (₦)</label>
          <input type="number" step="0.01" id="edit_cost_price" name="cost_price" required>
        </div>
        <div class="form-group">
          <label>Selling Price (₦)</label>
          <input type="number" step="0.01" id="edit_selling_price" name="selling_price" required>
        </div>
      </div>

      <div class="form-group">
        <label>Low Stock Threshold</label>
        <input type="number" id="edit_low_stock_threshold" name="low_stock_threshold" required>
      </div>

      <div class="modal-actions">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('editProductModal').style.display='none'">Cancel</button>
        <button type="submit" class="btn btn-primary">Update Product</button>
      </div>
    </form>
  </div>
</div>

<script>
  function openEditModal(product) {
    document.getElementById('editProductForm').action = '/inventory/' + product.id;
    document.getElementById('edit_name').value = product.name;
    document.getElementById('edit_brand').value = product.brand || '';
    document.getElementById('edit_category').value = product.category;
    document.getElementById('edit_quality').value = product.quality;
    if (window.jQuery && jQuery.fn.select2) {
      jQuery('#edit_category').trigger('change.select2');
      jQuery('#edit_quality').trigger('change.select2');
    }
    document.getElementById('edit_cost_price').value = product.cost_price;
    document.getElementById('edit_selling_price').value = product.selling_price;
    document.getElementById('edit_low_stock_threshold').value = product.low_stock_threshold;
    document.getElementById('editProductModal').style.display = 'flex';
  }
</script>
@endif
@endsection
