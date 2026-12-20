@extends('layouts.app', ['title' => 'Expense Tracker'])

@section('content')
<div class="stats-grid mb-4">
  <div class="stat-card danger">
    <div class="stat-icon rose"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="14" x="2" y="5" rx="2"></rect><line x1="2" x2="22" y1="10" y2="10"></line><path d="M6 14h2"></path></svg></div>
    <div class="stat-label">Total Filtered Expenses</div>
    <div class="stat-value mono red-text" title="{{ money($totalExpenses) }}">{{ shortMoney($totalExpenses) }}</div>
  </div>
</div>

<div class="toolbar mb-4">
  <div class="toolbar-left">
    <form class="filter-group" method="GET" action="{{ route('expenses.index') }}">
      <div class="filter-selects">
        <select name="category" onchange="this.form.submit()" class="select2-filter {{ request('category') ? 'filter-active' : '' }}">
          <option value="">— All Categories —</option>
          <option value="Rent" {{ request('category') == 'Rent' ? 'selected' : '' }}>Rent</option>
          <option value="Electricity" {{ request('category') == 'Electricity' ? 'selected' : '' }}>Electricity</option>
          <option value="Salary" {{ request('category') == 'Salary' ? 'selected' : '' }}>Salary</option>
          <option value="Marketing" {{ request('category') == 'Marketing' ? 'selected' : '' }}>Marketing</option>
          <option value="Transport" {{ request('category') == 'Transport' ? 'selected' : '' }}>Transport</option>
          <option value="Others" {{ request('category') == 'Others' ? 'selected' : '' }}>Others</option>
        </select>
      </div>
      @if(request('category'))
        <a href="{{ route('expenses.index') }}" class="btn btn-ghost btn-xs">Clear</a>
      @endif
    </form>
  </div>

  <div class="toolbar-right">
    <button class="btn btn-primary" onclick="document.getElementById('expenseModal').style.display='flex'">
      + Log New Expense
    </button>
  </div>
</div>

<div class="card">
  @if($expenses->isEmpty())
    <div class="empty-state">No business expense records found.</div>
  @else
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Expense Date</th>
            <th>Category</th>
            <th>Description</th>
            <th>Amount</th>
            <th>Logged By</th>
            <th style="text-align:right;">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($expenses as $e)
          <tr>
            <td class="dim small">{{ date('d M Y', strtotime($e->expense_date)) }}</td>
            <td><span class="tag">{{ $e->category }}</span></td>
            <td>{{ $e->description ?? 'N/A' }}</td>
            <td class="mono red-text"><strong>{{ money($e->amount) }}</strong></td>
            <td class="dim">{{ $e->user->full_name ?? 'System' }}</td>
            <td style="text-align:right;">
              <form action="{{ route('expenses.destroy', $e->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this expense entry?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-xs btn-danger">Delete</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div style="padding:16px;">
      {{ $expenses->links() }}
    </div>
  @endif
</div>

<!-- Modal: Log Expense -->
<div id="expenseModal" class="modal-overlay" style="display:none;" onclick="if(event.target===this)this.style.display='none'">
  <div class="modal">
    <div class="modal-header">
      <h3>Record Business Expense</h3>
      <button class="modal-close" onclick="document.getElementById('expenseModal').style.display='none'">✕</button>
    </div>
    <form method="POST" action="{{ route('expenses.store') }}" class="modal-form">
      @csrf
      <div class="form-group mb-3">
        <label>Category *</label>
        <select name="category" required>
          <option value="Rent">Rent</option>
          <option value="Electricity">Electricity / Generator</option>
          <option value="Salary">Staff Salary</option>
          <option value="Marketing">Marketing / Ads</option>
          <option value="Transport">Transport / Logistics</option>
          <option value="Others" selected>Others</option>
        </select>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Amount (₦) *</label>
          <input type="number" step="0.01" name="amount" min="0.01" required placeholder="0.00" class="mono">
        </div>
        <div class="form-group">
          <label>Expense Date *</label>
          <input type="date" name="expense_date" value="{{ date('Y-m-d') }}" required>
        </div>
      </div>

      <div class="form-group mb-4">
        <label>Description / Remarks</label>
        <textarea name="description" rows="2" placeholder="Details of expense"></textarea>
      </div>

      <div class="modal-actions">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('expenseModal').style.display='none'">Cancel</button>
        <button type="submit" class="btn btn-primary">Save Expense</button>
      </div>
    </form>
  </div>
</div>
@endsection
