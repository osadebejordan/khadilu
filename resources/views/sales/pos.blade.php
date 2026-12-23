@extends('layouts.app', ['title' => 'Record Sale (POS)'])

@section('content')
<div class="dash-grid" style="align-items: start;">
  <!-- Left Column: Search & Cart Table -->
  <div>
    <div class="card mb-4 pos-search-card" style="overflow:visible;">
      <div class="card-header">
        <h3 style="display:flex; align-items:center; gap:8px;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="color:var(--hub-ink-muted);" aria-hidden="true"><path d="m21 21-4.34-4.34"></path><circle cx="11" cy="11" r="8"></circle></svg> Add Items to Cart</h3>
      </div>
      <div style="padding: 16px 20px; position:relative;">
        <div class="search-box-wrapper" style="max-width:100%;">
          <input type="text" id="posSearch" placeholder="Type product model name, brand, or scan SKU..." autocomplete="off" style="height: 48px; font-size: 1.05rem; padding-left: 16px;">
        </div>
        <div id="searchResults" style="display:none; position:absolute; top:100%; left:20px; right:20px; background:var(--surface-2); border:1px solid var(--border-l); border-radius:var(--radius-sm); box-shadow:var(--shadow); z-index:9999; max-height:320px; overflow-y:auto; margin-top:4px;"></div>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h3 style="display:flex; align-items:center; gap:8px;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="color:var(--hub-ink-muted);" aria-hidden="true"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg> Current Cart Items</h3>
      </div>
      <div class="table-wrap">
        <table class="data-table" id="cartTable">
          <thead>
            <tr>
              <th>Item / Model</th>
              <th>Unit Price</th>
              <th style="width:90px;">Qty</th>
              <th>Subtotal</th>
              <th style="width:40px;"></th>
            </tr>
          </thead>
          <tbody id="cartBody">
            <tr id="emptyCartRow">
              <td colspan="5" class="empty-state" style="padding:32px 16px;">
                Cart is empty. Search devices or scan SKUs above to add items.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Right Column: Checkout Summary -->
  <div>
    <div class="card pos-checkout-card" style="position:sticky; top:20px;">
      <div class="card-header">
        <h3>Receipt & Payment Details</h3>
      </div>
      <div style="padding: 20px;">
        <form id="checkoutForm">
          <div class="form-group">
            <label>Customer Name *</label>
            <input type="text" id="customer_name" value="Walk-in Customer" required>
          </div>

          <div class="form-group">
            <label>Link Customer Account (Debt Ledger)</label>
            <select id="customer_id" class="select2-search" data-placeholder="Search customer by name or phone..." data-allow-clear="true">
              <option value=""></option>
              @foreach($customers as $c)
                <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone ?? 'No Phone' }})</option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label>Payment Method *</label>
            <select id="payment_method" required>
              <option value="Cash">Cash</option>
              <option value="Transfer">Bank Transfer</option>
              <option value="POS">POS Terminal</option>
              <option value="Other">Other</option>
            </select>
          </div>

          <div style="background:var(--surface-2); padding:16px; border-radius:var(--radius-sm); margin:18px 0; border:1px solid var(--border);">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
              <span class="dim" style="font-weight:700;">Cart Total:</span>
              <span id="cartTotalDisplay" class="mono accent-text" style="font-size:1.6rem; font-weight:800;">₦0.00</span>
            </div>

            <div class="form-group" style="margin-bottom:8px;">
              <label>Amount Paid (₦) *</label>
              <input type="number" step="0.01" id="amount_paid" value="0.00" min="0" required style="font-size:1.2rem; font-weight:700; height:44px;" class="mono">
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:10px; font-size:0.85rem;">
              <span class="dim">Balance / Change:</span>
              <span id="balanceDisplay" class="mono bold green-text">₦0.00</span>
            </div>
          </div>

          <div class="form-group mb-4">
            <label>Transaction Notes</label>
            <input type="text" id="notes" placeholder="Optional notes or warranty details">
          </div>

          <button type="submit" id="btnCheckout" class="btn btn-primary btn-full" style="height:48px; font-size:1.05rem; font-weight:800;" disabled>
            Complete Sale & Issue Receipt →
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  let cart = [];

  document.addEventListener('DOMContentLoaded', () => {
    const posSearch = document.getElementById('posSearch');
    const searchResults = document.getElementById('searchResults');
    const checkoutForm = document.getElementById('checkoutForm');
    const customerSelect = document.getElementById('customer_id');

    customerSelect.addEventListener('change', (e) => {
      const selectedOption = e.target.options[e.target.selectedIndex];
      if (e.target.value) {
        document.getElementById('customer_name').value = selectedOption.text.split('(')[0].trim();
      }
    });

    posSearch.addEventListener('input', async (e) => {
      const q = e.target.value.trim();
      if (q.length < 1) {
        searchResults.style.display = 'none';
        return;
      }

      try {
        const res = await fetch(`/sales/search-products?q=${encodeURIComponent(q)}`);
        const products = await res.json();

        if (products.length === 0) {
          const noResults = document.createElement('div');
          noResults.className = 'empty-state';
          noResults.style.padding = '16px';
          noResults.textContent = 'No matching devices found.';
          searchResults.replaceChildren(noResults);
        } else {
          searchResults.replaceChildren(...products.map(createSearchResultElement));
        }
        searchResults.style.display = 'block';
      } catch (err) {
        console.error(err);
      }
    });

    document.addEventListener('click', (e) => {
      if (!posSearch.contains(e.target) && !searchResults.contains(e.target)) {
        searchResults.style.display = 'none';
      }
    });

    document.getElementById('amount_paid').addEventListener('input', updateCartTotals);

    checkoutForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (cart.length === 0) return alert('Cart is empty.');

      const btn = document.getElementById('btnCheckout');
      btn.disabled = true;
      btn.innerText = 'Processing Sale...';

      const payload = {
        customer_name: document.getElementById('customer_name').value.trim(),
        customer_id: document.getElementById('customer_id').value || null,
        payment_method: document.getElementById('payment_method').value,
        amount_paid: parseFloat(document.getElementById('amount_paid').value || 0),
        notes: document.getElementById('notes').value.trim(),
        cart: cart.map(item => ({
          product_id: item.id,
          quantity: item.qty
        }))
      };

      try {
        const res = await fetch('{{ route("sales.checkout") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          },
          body: JSON.stringify(payload)
        });

        const data = await res.json();
        if (data.success) {
          window.location.href = data.redirect_url;
        } else {
          alert(data.message || 'Error processing transaction.');
          btn.disabled = false;
          btn.innerText = 'Complete Sale & Issue Receipt →';
        }
      } catch (err) {
        alert('Server error processing payment.');
        btn.disabled = false;
        btn.innerText = 'Complete Sale & Issue Receipt →';
      }
    });
  });

  function createSearchResultElement(product) {
    const result = document.createElement('div');
    result.className = 'inflow-row';
    result.setAttribute('role', 'button');
    result.tabIndex = 0;
    result.style.cursor = 'pointer';
    result.style.padding = '12px 16px';

    const addProductToCart = () => addToCart(product);
    result.addEventListener('click', addProductToCart);
    result.addEventListener('keydown', (event) => {
      if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        addProductToCart();
      }
    });

    const productDetails = document.createElement('div');
    const productName = document.createElement('strong');
    productName.className = 'accent-text';
    productName.textContent = product.name;

    const productQuality = document.createElement('span');
    productQuality.className = 'quality-tag-inline';
    productQuality.textContent = `[${product.quality}]`;

    const productMeta = document.createElement('div');
    productMeta.className = 'dim small';
    productMeta.textContent = `SKU: ${product.sku} · Category: ${product.category}`;
    productDetails.append(productName, document.createTextNode(' '), productQuality, productMeta);

    const productStock = document.createElement('div');
    productStock.style.textAlign = 'right';

    const productPrice = document.createElement('div');
    productPrice.className = 'mono bold accent-text';
    productPrice.textContent = product.formatted_price;

    const stockCount = document.createElement('div');
    stockCount.className = 'pill pill-green';
    stockCount.style.fontSize = '0.7rem';
    stockCount.textContent = `${product.current_stock} in stock`;
    productStock.append(productPrice, stockCount);

    result.append(productDetails, productStock);

    return result;
  }

  function addToCart(product) {
    document.getElementById('searchResults').style.display = 'none';
    document.getElementById('posSearch').value = '';

    const existing = cart.find(item => item.id === product.id);
    if (existing) {
      if (existing.qty < product.current_stock) {
        existing.qty++;
      } else {
        alert('Stock limit reached for ' + product.name + ' (' + product.current_stock + ').');
      }
    } else {
      cart.push({ ...product, qty: 1 });
    }
    renderCart();
  }

  function updateQty(index, newQty) {
    const item = cart[index];
    newQty = parseInt(newQty);
    if (isNaN(newQty) || newQty < 1) newQty = 1;
    if (newQty > item.current_stock) {
      alert('Stock limit reached (' + item.current_stock + ').');
      newQty = item.current_stock;
    }
    item.qty = newQty;
    renderCart();
  }

  function removeFromCart(index) {
    cart.splice(index, 1);
    renderCart();
  }

  function renderCart() {
    const tbody = document.getElementById('cartBody');
    if (cart.length === 0) {
      const emptyRow = document.createElement('tr');
      emptyRow.id = 'emptyCartRow';

      const emptyCell = document.createElement('td');
      emptyCell.colSpan = 5;
      emptyCell.className = 'empty-state';
      emptyCell.style.padding = '32px 16px';
      emptyCell.textContent = 'Cart is empty. Search devices or scan SKUs above to add items.';
      emptyRow.append(emptyCell);

      tbody.replaceChildren(emptyRow);
      document.getElementById('btnCheckout').disabled = true;
    } else {
      const rows = cart.map((item, index) => {
        const row = document.createElement('tr');

        const itemCell = document.createElement('td');
        itemCell.className = 'bold accent-text';
        const itemName = document.createElement('span');
        itemName.textContent = item.name;
        const itemQuality = document.createElement('span');
        itemQuality.className = 'quality-tag-inline';
        itemQuality.textContent = `[${item.quality}]`;
        const itemSku = document.createElement('div');
        itemSku.className = 'dim small';
        itemSku.textContent = item.sku;
        itemCell.append(itemName, document.createTextNode(' '), itemQuality, itemSku);

        const priceCell = document.createElement('td');
        priceCell.className = 'mono';
        priceCell.textContent = `₦${item.selling_price.toLocaleString()}`;

        const quantityCell = document.createElement('td');
        const quantityInput = document.createElement('input');
        quantityInput.type = 'number';
        quantityInput.style.cssText = 'width:70px; height:32px; padding:4px 8px;';
        quantityInput.value = item.qty;
        quantityInput.min = 1;
        quantityInput.max = item.current_stock;
        quantityInput.addEventListener('change', () => updateQty(index, quantityInput.value));
        quantityCell.append(quantityInput);

        const subtotalCell = document.createElement('td');
        subtotalCell.className = 'mono bold accent-text';
        subtotalCell.textContent = `₦${(item.selling_price * item.qty).toLocaleString()}`;

        const removeCell = document.createElement('td');
        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.className = 'btn btn-xs btn-danger';
        removeButton.textContent = '✕';
        removeButton.addEventListener('click', () => removeFromCart(index));
        removeCell.append(removeButton);

        row.append(itemCell, priceCell, quantityCell, subtotalCell, removeCell);

        return row;
      });

      tbody.replaceChildren(...rows);
      document.getElementById('btnCheckout').disabled = false;
    }

    updateCartTotals();
  }

  function updateCartTotals() {
    const total = cart.reduce((sum, item) => sum + (item.selling_price * item.qty), 0);
    document.getElementById('cartTotalDisplay').innerText = '₦' + total.toLocaleString('en-US', { minimumFractionDigits: 2 });
    
    const paidInput = document.getElementById('amount_paid');
    if (!paidInput.dataset.manual) {
      paidInput.value = total.toFixed(2);
    }

    const paid = parseFloat(paidInput.value || 0);
    const diff = paid - total;
    const balanceDisplay = document.getElementById('balanceDisplay');

    if (diff < 0) {
      balanceDisplay.className = 'mono bold red-text';
      balanceDisplay.innerText = 'Unpaid Debt: ₦' + Math.abs(diff).toLocaleString('en-US', { minimumFractionDigits: 2 });
    } else {
      balanceDisplay.className = 'mono bold green-text';
      balanceDisplay.innerText = 'Change: ₦' + diff.toLocaleString('en-US', { minimumFractionDigits: 2 });
    }
  }

  document.getElementById('amount_paid').addEventListener('focus', function() {
    this.dataset.manual = "true";
  });
</script>
@endsection
