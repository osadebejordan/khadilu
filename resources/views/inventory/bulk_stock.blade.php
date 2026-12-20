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
              <td style="min-width: 280px;">
                <select name="items[0][product_id]" class="select2-search" data-placeholder="Search product by name, quality or SKU..." data-allow-clear="true" required>
                  <option value=""></option>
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

<template id="productOptionsTemplate">
  <option value=""></option>
  @foreach($products as $product)
    <option value="{{ $product->id }}">{{ $product->name }} [{{ $product->quality }}] (Stock: {{ $product->current_stock }} | SKU: {{ $product->sku }})</option>
  @endforeach
</template>

<script>
  let rowIndex = 1;

  function addRow() {
    const tbody = document.getElementById('bulkRows');
    const optionsTemplate = document.getElementById('productOptionsTemplate');
    const tr = document.createElement('tr');
    tr.className = 'stock-row';
    tr.innerHTML = `
      <td style="min-width: 280px;">
        <select name="items[${rowIndex}][product_id]" class="select2-search" data-placeholder="Search product by name, quality or SKU..." data-allow-clear="true" required></select>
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
    const select = tr.querySelector('select');
    select.appendChild(optionsTemplate.content.cloneNode(true));
    tbody.appendChild(tr);
    if (window.initSearchableSelects) {
      window.initSearchableSelects(tr);
    }
    rowIndex++;
  }

  function removeRow(btn) {
    const rows = document.querySelectorAll('#bulkRows tr');
    if (rows.length > 1) {
      const tr = btn.closest('tr');
      const select = tr.querySelector('select.select2-hidden-accessible');
      if (select && window.jQuery && jQuery.fn.select2) {
        jQuery(select).select2('destroy');
      }
      tr.remove();
    } else {
      alert('You must submit at least one product row.');
    }
  }
</script>
@endsection
