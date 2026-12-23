@extends('layouts.app', ['title' => 'Manage Users'])

@section('content')
<div class="toolbar mb-4">
  <div class="toolbar-left">
    <h3 style="margin:0; font-size:1.1rem;">System User Accounts & Roles</h3>
  </div>
  <div class="toolbar-right">
    <button class="btn btn-primary" onclick="document.getElementById('userModal').style.display='flex'">
      + Create User Account
    </button>
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Full Name</th>
          <th>Username</th>
          <th>Role Access</th>
          <th>Created At</th>
          <th style="text-align:right;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($users as $u)
        <tr>
          <td class="bold accent-text">{{ $u->full_name }}</td>
          <td class="mono small">{{ $u->username }}</td>
          <td>
            @if($u->role === 'admin')
              <span class="stock-badge blue">Administrator</span>
            @elseif($u->role === 'sub-admin')
              <span class="stock-badge yellow">Sub-Admin</span>
            @else
              <span class="tag">Staff User</span>
            @endif
          </td>
          <td class="dim small">{{ $u->created_at->format('d M Y') }}</td>
          <td style="text-align:right;">
            @if($u->id !== auth()->id())
              <form action="{{ route('users.destroy', $u->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete account for {{ addslashes($u->username) }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-xs btn-danger">Delete</button>
              </form>
            @else
              <span class="dim small">(Current Session)</span>
            @endif
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<!-- Modal: Create User -->
<div id="userModal" class="modal-overlay" style="display:none;" onclick="if(event.target===this)this.style.display='none'">
  <div class="modal">
    <div class="modal-header">
      <h3>Create New User Account</h3>
      <button class="modal-close" onclick="document.getElementById('userModal').style.display='none'">✕</button>
    </div>
    <form method="POST" action="{{ route('users.store') }}" class="modal-form">
      @csrf
      <div class="form-group mb-3">
        <label>Full Name *</label>
        <input type="text" name="full_name" required placeholder="e.g. John Doe">
      </div>

      <div class="form-group mb-3">
        <label>Username *</label>
        <input type="text" name="username" required placeholder="johndoe">
      </div>

      <div class="form-group mb-3">
        <label>Password *</label>
        <input type="password" name="password" required minlength="6" placeholder="At least 6 characters">
      </div>

      <div class="form-group mb-4">
        <label>Role Access *</label>
        <select name="role" required>
          <option value="staff" selected>Staff (POS, stock entry, and repairs)</option>
          <option value="sub-admin">Sub-Admin (Reports, expenses, returns, and customers)</option>
          <option value="admin">Administrator (Full Access)</option>
        </select>
      </div>

      <div class="modal-actions">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('userModal').style.display='none'">Cancel</button>
        <button type="submit" class="btn btn-primary">Create Account</button>
      </div>
    </form>
  </div>
</div>
@endsection
