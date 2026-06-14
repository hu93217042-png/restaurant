@extends('layouts.app')
@section('title','Add Employee')
@section('page-title','Add Employee')
@section('breadcrumb','Home / Employees / Add')
@section('content')
<div class="page-header">
    <div class="page-info"><h1>Add New Employee</h1><p>Add a new staff member</p></div>
    <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back</a>
</div>
<div class="row justify-content-center"><div class="col-lg-8">
<div class="card"><div class="card-header"><span class="card-title"><i class="bi bi-person-plus me-2 text-primary"></i>Employee Information</span></div>
<div class="card-body">
<form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Full Name <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Email <span class="text-danger">*</span></label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Phone <span class="text-danger">*</span></label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Role <span class="text-danger">*</span></label>
        <select name="role" class="form-select" required>
            <option value="">Select Role...</option>
            @foreach(['manager','waiter','cashier','chef','host','cleaner'] as $r)
            <option value="{{ $r }}" {{ old('role') == $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Salary ($)</label>
        <div class="input-group">
            <span class="input-group-text">$</span>
            <input type="number" name="salary" class="form-control" value="{{ old('salary') }}" step="0.01" min="0">
        </div>
    </div>
    <div class="col-md-4">
        <label class="form-label">Hire Date <span class="text-danger">*</span></label>
        <input type="date" name="hire_date" class="form-control" value="{{ old('hire_date', date('Y-m-d')) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Status <span class="text-danger">*</span></label>
        <select name="status" class="form-select" required>
            <option value="active" {{ old('status','active') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">Emergency Contact</label>
        <input type="text" name="emergency_contact" class="form-control" value="{{ old('emergency_contact') }}" placeholder="Name & phone number">
    </div>
    <div class="col-md-6">
        <label class="form-label">Photo</label>
        <input type="file" name="avatar" class="form-control" accept="image/*">
    </div>
    <div class="col-12 pt-2">
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-2"></i>Add Employee</button>
            <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
        </div>
    </div>
</div>
</form>
</div>
</div>
</div></div>
@endsection
