@extends('layouts.app', ['title' => 'Product Attributes'])

@section('content')
<div class="dash-grid dash-grid--equal" style="align-items:start;">
  <!-- Categories Card -->
  <div class="card">
    <div class="card-header">
      <h3>Product Categories</h3>
    </div>
    <div style="padding: 20px;">
      <form method="POST" action="{{ route('attributes.category.store') }}" style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:20px;">
        @csrf
        <input type="text" name="name" placeholder="New Category Name..." required>
        <button type="submit" class="btn btn-primary" style="white-space:nowrap;">+ Add</button>
      </form>

      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Category Name</th>
              <th style="text-align:right;">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($categories as $category)
            <tr>
              <td class="bold accent-text">{{ $category->name }}</td>
              <td style="text-align:right;">
                <form action="{{ route('attributes.category.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Delete category?')">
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
    </div>
  </div>

  <!-- Qualities Card -->
  <div class="card">
    <div class="card-header">
      <h3>Quality Grades</h3>
    </div>
    <div style="padding: 20px;">
      <form method="POST" action="{{ route('attributes.quality.store') }}" style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:20px;">
        @csrf
        <input type="text" name="name" placeholder="e.g. Original, Generic..." required>
        <button type="submit" class="btn btn-primary" style="white-space:nowrap;">+ Add</button>
      </form>

      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Quality Grade Name</th>
              <th style="text-align:right;">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($qualities as $quality)
            <tr>
              <td class="bold accent-text">{{ $quality->name }}</td>
              <td style="text-align:right;">
                <form action="{{ route('attributes.quality.destroy', $quality->id) }}" method="POST" onsubmit="return confirm('Delete quality grade?')">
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
    </div>
  </div>
</div>
@endsection
