@extends('layouts.app')
@section('title', 'List an Item – StyleSwap')

@section('content')
<div class="container py-5" style="max-width:760px;">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('user.products') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
        <div>
            <h4 class="mb-0 fw-700">List Your Item</h4>
            <p class="text-muted small mb-0">Fill in the details below. Your listing will be reviewed before going live.</p>
        </div>
    </div>

    <div class="card p-4 p-md-5">
        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
            @csrf

            <h6 class="fw-700 mb-3 text-muted text-uppercase small">Basic Info</h6>
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <label class="form-label small fw-600">Product Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}" placeholder="e.g. Zara Floral Summer Dress" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-600">Category <span class="text-danger">*</span></label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">Select category...</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-600">Brand</label>
                    <input type="text" name="brand" class="form-control" value="{{ old('brand') }}" placeholder="e.g. Zara, H&M, Nike">
                </div>
                <div class="col-12">
                    <label class="form-label small fw-600">Description <span class="text-danger">*</span></label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                              rows="4" placeholder="Describe the item – style, material, how often worn, any defects..." required>{{ old('description') }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <h6 class="fw-700 mb-3 text-muted text-uppercase small">Condition & Details</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label small fw-600">Condition <span class="text-danger">*</span></label>
                    <select name="condition" class="form-select @error('condition') is-invalid @enderror" required>
                        <option value="">Select condition...</option>
                        <option value="new" {{ old('condition')=='new'?'selected':'' }}>Brand New</option>
                        <option value="like_new" {{ old('condition')=='like_new'?'selected':'' }}>Like New</option>
                        <option value="good" {{ old('condition')=='good'?'selected':'' }}>Good</option>
                        <option value="fair" {{ old('condition')=='fair'?'selected':'' }}>Fair</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-600">Size</label>
                    <input type="text" name="size" class="form-control" value="{{ old('size') }}" placeholder="XS / S / M / L / 32 / 38">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-600">Color</label>
                    <input type="text" name="color" class="form-control" value="{{ old('color') }}" placeholder="e.g. Navy Blue">
                </div>
            </div>

            <h6 class="fw-700 mb-3 text-muted text-uppercase small">Pricing & Listing Type</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label small fw-600">Price (LKR) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">LKR</span>
                        <input type="number" name="price" class="form-control @error('price') is-invalid @enderror"
                               value="{{ old('price') }}" min="0" step="0.01" placeholder="0.00" required>
                    </div>
                    @error('price')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-600">Listing Type <span class="text-danger">*</span></label>
                    <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                        <option value="">Select type...</option>
                        <option value="sell" {{ old('type')=='sell'?'selected':'' }}>For Sale Only</option>
                        <option value="swap" {{ old('type')=='swap'?'selected':'' }}>For Swap Only</option>
                        <option value="both" {{ old('type')=='both'?'selected':'' }}>Sale & Swap</option>
                    </select>
                </div>
            </div>

            <h6 class="fw-700 mb-3 text-muted text-uppercase small">Photos</h6>
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <label class="form-label small fw-600">Main Photo <span class="text-danger">*</span></label>
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                           accept="image/*" required onchange="previewImage(this)">
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div id="imagePreview" class="mt-2 d-none">
                        <img id="previewImg" src="" width="120" height="120"
                             class="rounded border" style="object-fit:cover;" alt="Preview">
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-600">Additional Photos (optional, max 4)</label>
                    <input type="file" name="gallery[]" class="form-control" accept="image/*" multiple>
                </div>
            </div>

            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-success px-5">
                    <i class="bi bi-check-circle me-2"></i>Submit for Review
                </button>
                <a href="{{ route('user.products') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
            <p class="small text-muted mt-3"><i class="bi bi-info-circle me-1"></i>Your listing will be reviewed by our team within 24 hours before appearing on the site.</p>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').classList.remove('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
