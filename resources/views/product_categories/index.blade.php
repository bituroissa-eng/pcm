@extends('layouts.pcm')

@section('title', 'Product Categories')
@section('page_title', 'Product Categories')
@section('page_subtitle', 'Manage product categories and groupings')

@section('content')
<div class="grid-2">
    <div class="card">
        <div class="card-title">Create Product Category</div>
        <div class="card-subtitle">Define a new category to group your products in the catalog and POS.</div>
        <form action="{{ route('manager.category.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Category Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Beverages, Toiletries" required>
            </div>
            <div class="form-group">
                <label class="form-label">Description (Optional)</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Category details or notes..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Add Category</button>
        </form>
    </div>

    <div class="card">
        <div class="card-title">Registered Categories</div>
        <div class="card-subtitle">List of product categories and item counts</div>
        <div class="table-wrap">
            <table class="pcm-table">
                <thead>
                    <tr>
                        <th>Category Name</th>
                        <th>Description</th>
                        <th>Products Count</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $cat)
                    <tr>
                        <td><strong>{{ $cat->name }}</strong></td>
                        <td>{{ $cat->description ?? '—' }}</td>
                        <td><span class="badge badge-info">{{ $cat->products_count }} products</span></td>
                        <td>
                            @if($cat->products_count == 0)
                                <form action="{{ route('manager.category.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this category?');" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-danger">Delete</button>
                                </form>
                            @else
                                <span style="font-size: 11px; color: var(--text-muted);">In Use</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 20px;">No categories created yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
