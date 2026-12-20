@extends('layouts.app', ['title' => 'Record Sale (POS)'])

@section('content')
<div class="dash-grid" style="grid-template-columns: 1.5fr 1fr; align-items: start;">
  <!-- Left Column: Search & Cart Table -->
  <div>
    <div class="card mb-4" style="overflow:visible;">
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
    <div class="card" style="position:sticky; top:20px;">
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
          searchResults.innerHTML = '<div class="empty-state" style="padding:16px;">No matching devices found.</div>';
        } else {
          searchResults.innerHTML = products.map(p => `
            <div class="inflow-row" onclick='addToCart(${JSON.stringify(p)})' style="cursor:pointer; padding:12px 16px;">
              <div>
                <strong class="accent-text">${p.name}</strong> <span class="quality-tag-inline">[${p.quality}]</span>
                <div class="dim small">SKU: ${p.sku} · Category: ${p.category}</div>
              </div>
              <div style="text-align:right;">
                <div class="mono bold accent-text">${p.formatted_price}</div>
                <div class="pill pill-green" style="font-size:0.7rem;">${p.current_stock} in stock</div>
              </div>
            </div>
          `).join('');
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
          quantity: item.qty,
          price: item.selling_price
        }))
      };

      try {
        const res = await fetch('{{ route("sales.checkout") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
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
      tbody.innerHTML = '<tr id="emptyCartRow"><td colspan="5" class="empty-state" style="padding:32px 16px;">Cart is empty. Search devices or scan SKUs above to add items.</td></tr>';
      document.getElementById('btnCheckout').disabled = true;
    } else {
      tbody.innerHTML = cart.map((item, index) => `
        <tr>
          <td class="bold accent-text">
            ${item.name} <span class="quality-tag-inline">[${item.quality}]</span>
            <div class="dim small">${item.sku}</div>
          </td>
          <td class="mono">₦${item.selling_price.toLocaleString()}</td>
          <td>
            <input type="number" style="width:70px; height:32px; padding:4px 8px;" value="${item.qty}" min="1" max="${item.current_stock}" onchange="updateQty(${index}, this.value)">
          </td>
          <td class="mono bold accent-text">₦${(item.selling_price * item.qty).toLocaleString()}</td>
          <td>
            <button class="btn btn-xs btn-danger" onclick="removeFromCart(${index})">✕</button>
          </td>
        </tr>
      `).join('');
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
