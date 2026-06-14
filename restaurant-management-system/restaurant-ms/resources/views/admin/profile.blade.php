@extends('layouts.app')
@section('title', 'Profile Settings')
@section('page-title', 'Profile Settings')
@section('breadcrumb', 'Home / Settings')

@section('content')
<div class="page-header">
    <div class="page-info">
        <h1>Profile Settings</h1>
        <p>Manage your account information and security</p>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card text-center py-4">
            <img src="{{ $user->avatar_url }}" class="avatar mx-auto mb-3" style="width:90px;height:90px;border-radius:20px;">
            <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
            <div class="text-muted mb-2" style="font-size:13px;">{{ $user->email }}</div>
            <div><span class="badge bg-{{ $user->role_color }}">{{ $user->role_label }}</span></div>
            <div class="text-muted mt-3" style="font-size:12px;">
                <i class="bi bi-calendar me-1"></i>Member since {{ $user->created_at->format('M Y') }}
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <!-- Profile Form -->
        <div class="card mb-3">
            <div class="card-header"><span class="card-title"><i class="bi bi-person me-2"></i>Personal Information</span></div>
            <div class="card-body">
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PATCH')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Profile Picture</label>
                            <input type="file" name="avatar" class="form-control" accept="image/*">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-2"></i>Save Changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Password Form -->
        <div class="card">
            <div class="card-header"><span class="card-title"><i class="bi bi-shield-lock me-2"></i>Change Password</span></div>
            <div class="card-body">
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                            @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">New Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Min. 8 characters" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-warning"><i class="bi bi-key me-2"></i>Update Password</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
