@extends('layouts.app', ['title' => 'Stock Entry'])

@section('content')
<div class="card mb-4">
  <div class="card-header">
    <h3>Stock Inflow / Restock Entry</h3>
  </div>
  <div style="padding: 20px;">
    <form method="POST" action="{{ route('inventory.bulk_stock.store') }}">
      @csrf
      <div class="form-row mb-4">
        <div class="form-group">
          <label>Supplier Name</label>
          <input type="text" name="supplier" placeholder="e.g. Lagos Wholesale Electronics Market">
        </div>
        <div class="form-group">
          <label>Notes / Reference</label>
          <input type="text" name="notes" placeholder="Invoice # or delivery note reference">
        </div>
      </div>

      <div class="table-wrap">
        <table class="data-table" id="bulkStockTable">
          <thead>
            <tr>
              <th style="width:45%;">Select Device Product</th>
              <th style="width:20%;">Quantity to Add</th>
              <th style="width:25%;">Cost per Unit (₦)</th>
              <th style="width:10%; text-align:right;">Action</th>
            </tr>
          </thead>
          <tbody id="bulkRows">
            <tr class="stock-row">
              <td>
                <select name="items[0][product_id]" required>
                  <option value="">-- Choose Product --</option>
                  @foreach($products as $product)
                    <option value="{{ $product->id }}">{{ $product->name }} [{{ $product->quality }}] (Stock: {{ $product->current_stock }} | SKU: {{ $product->sku }})</option>
                  @endforeach
                </select>
              </td>
              <td>
                <input type="number" name="items[0][quantity]" min="1" required placeholder="0">
              </td>
              <td>
                <input type="number" step="0.01" name="items[0][cost_per_unit]" min="0" required placeholder="0.00" class="mono">
              </td>
              <td style="text-align:right;">
                <button type="button" class="btn btn-xs btn-danger" onclick="removeRow(this)">Remove</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div style="display:flex; justify-content:space-between; align-items:center; margin-top:20px;">
        <button type="button" class="btn btn-ghost" onclick="addRow()">+ Add Another Product Row</button>
        <button type="submit" class="btn btn-primary" style="padding:10px 24px; font-weight:800;">Submit Stock Entry →</button>
      </div>
    </form>
  </div>
</div>

<script>
  let rowIndex = 1;
  const productOptions = `@foreach($products as $product)<option value="{{ $product->id }}">{{ addslashes($product->name) }} [{{ addslashes($product->quality) }}] (Stock: {{ $product->current_stock }} | SKU: {{ $product->sku }})</option>@endforeach`;

  function addRow() {
    const tbody = document.getElementById('bulkRows');
    const tr = document.createElement('tr');
    tr.className = 'stock-row';
    tr.innerHTML = `
      <td>
        <select name="items[${rowIndex}][product_id]" required>
          <option value="">-- Choose Product --</option>
          ${productOptions}
        </select>
      </td>
      <td>
        <input type="number" name="items[${rowIndex}][quantity]" min="1" required placeholder="0">
      </td>
      <td>
        <input type="number" step="0.01" name="items[${rowIndex}][cost_per_unit]" min="0" required placeholder="0.00" class="mono">
      </td>
      <td style="text-align:right;">
        <button type="button" class="btn btn-xs btn-danger" onclick="removeRow(this)">Remove</button>
      </td>
    `;
    tbody.appendChild(tr);
    rowIndex++;
  }

  function removeRow(btn) {
    const rows = document.querySelectorAll('#bulkRows tr');
    if (rows.length > 1) {
      btn.closest('tr').remove();
    } else {
      alert('You must submit at least one product row.');
    }
  }
</script>
@endsection
