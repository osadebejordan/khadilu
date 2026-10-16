@extends('layouts.app', ['title' => 'Customers & Debts'])

@section('content')
<div class="toolbar mb-4">
  <div class="toolbar-left">
    <form class="filter-group" method="GET" action="{{ route('customers.index') }}">
      <div class="search-box-wrapper">
        <input type="text" name="search" placeholder="Search customer name or phone..." value="{{ request('search') }}" class="{{ request('search') ? 'filter-active' : '' }}">
        <button type="submit" class="btn btn-primary btn-sm">Search</button>
      </div>
      @if(request('search'))
        <a href="{{ route('customers.index') }}" class="btn btn-ghost btn-xs">Clear</a>
      @endif
    </form>
  </div>
  <div class="toolbar-right">
    <button class="btn btn-primary" onclick="document.getElementById('addCustomerModal').style.display='flex'">
      + Add Customer Account
    </button>
  </div>
</div>

<div class="card">
  @if($customers->isEmpty())
    <div class="empty-state">No customer accounts registered yet.</div>
  @else
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Customer Name</th>
            <th>Phone</th>
            <th>Customer Type</th>
            <th>Calculated Balance</th>
            <th style="text-align:right;">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($customers as $customer)
          @php $balance = $customer->balance; @endphp
          <tr>
            <td class="bold accent-text">{{ $customer->name }}</td>
            <td class="dim">{{ $customer->phone ?? 'N/A' }}</td>
            <td><span class="tag">{{ $customer->type }}</span></td>
            <td>
              @if($balance > 0)
                <span class="stock-badge red">Owes: {{ money($balance) }}</span>
              @elseif($balance < 0)
                <span class="stock-badge green">Credit: {{ money(abs($balance)) }}</span>
              @else
                <span class="stock-badge yellow">Clear (₦0.00)</span>
              @endif
            </td>
            <td style="text-align:right;">
              <a href="{{ route('customers.show', $customer->id) }}" class="btn btn-xs btn-outline">View Debt Ledger →</a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div style="padding:16px;">
      {{ $customers->links() }}
    </div>
  @endif
</div>

<!-- Modal: Add Customer -->
<div id="addCustomerModal" class="modal-overlay" style="display:none;" onclick="if(event.target===this)this.style.display='none'">
  <div class="modal">
    <div class="modal-header">
      <h3>Add Customer Account</h3>
      <button class="modal-close" onclick="document.getElementById('addCustomerModal').style.display='none'">✕</button>
    </div>
    <form method="POST" action="{{ route('customers.store') }}" class="modal-form">
      @csrf
      <div class="form-group mb-3">
        <label>Customer Name *</label>
        <input type="text" name="name" required placeholder="e.g. Chukwuma OK">
      </div>

      <div class="form-group mb-3">
        <label>Phone Number</label>
        <input type="text" name="phone" placeholder="08012345678">
      </div>

      <div class="form-group mb-4">
        <label>Customer Type *</label>
        <select name="type" required>
          <option value="Retail">Retail</option>
          <option value="Wholesale">Wholesale</option>
          <option value="Repair">Repair Client</option>
          <option value="Both">Both Retail & Repair</option>
        </select>
      </div>

      <div class="modal-actions">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('addCustomerModal').style.display='none'">Cancel</button>
        <button type="submit" class="btn btn-primary">Save Customer</button>
      </div>
    </form>
  </div>
</div>
@endsection
