@extends('layouts.admin')
@section('title', 'Categories')
@section('page-title', 'Category Management')

@section('content')
<div class="row g-4">
    <!-- Add Category -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white fw-700">Add New Category</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.categories.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-600">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Women, Men, Accessories" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-600">Icon (emoji)</label>
                        <input type="text" name="icon" class="form-control" placeholder="e.g. 👗 👔 👟">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-600">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Short description..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-plus-circle me-2"></i>Add Category
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Categories List -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white fw-700">All Categories ({{ $categories->count() }})</div>
            <div class="card-body p-0">
                <table class="table table-hover admin-table mb-0">
                    <thead class="table-light">
                        <tr><th>Icon</th><th>Name</th><th>Slug</th><th>Products</th><th>Status</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $cat)
                        <tr>
                            <td style="font-size:1.5rem;">{{ $cat->icon ?? '📦' }}</td>
                            <td class="fw-600">{{ $cat->name }}</td>
                            <td><code class="small">{{ $cat->slug }}</code></td>
                            <td>{{ $cat->products_count }}</td>
                            <td>
                                <span class="badge bg-{{ $cat->active ? 'success' : 'secondary' }}">
                                    {{ $cat->active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}"
                                      onsubmit="return confirm('Delete category? This will affect all products.')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" {{ $cat->products_count > 0 ? 'disabled title=Has products' : '' }}>
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No categories yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
