@extends('layouts.app')
@section('title', 'Profile Settings')
@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-3">@include('user.partials.sidebar')</div>
        <div class="col-lg-9">
            <h4 class="mb-4">Profile Settings</h4>
            <div class="card p-4">
                <form method="POST" action="{{ route('user.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="text-center mb-4">
                        <img src="{{ $user->avatar_url }}" width="90" height="90"
                             class="rounded-circle border border-3" style="border-color:var(--green-mid)!important;" alt="">
                        <div class="mt-2">
                            <label class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-camera me-1"></i>Change Photo
                                <input type="file" name="avatar" class="d-none" accept="image/*">
                            </label>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-600">Full Name</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-600">Email</label>
                            <input type="email" class="form-control bg-light" value="{{ $user->email }}" disabled>
                            <div class="form-text">Email cannot be changed.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-600">Phone</label>
                            <input type="text" name="phone" class="form-control"
                                   value="{{ old('phone', $user->phone) }}" placeholder="+94 77 123 4567">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-600">Address</label>
                            <textarea name="address" class="form-control" rows="3"
                                      placeholder="Your delivery address...">{{ old('address', $user->address) }}</textarea>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-3">
                        <button type="submit" class="btn btn-success px-4">Save Changes</button>
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
