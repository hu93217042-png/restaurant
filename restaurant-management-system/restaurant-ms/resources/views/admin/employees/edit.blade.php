@extends('layouts.app')
@section('title','Edit Employee')
@section('page-title','Edit Employee')
@section('breadcrumb','Home / Employees / Edit')
@section('content')
<div class="page-header">
    <div class="page-info"><h1>Edit Employee</h1><p>Update {{ $employee->name }}'s information</p></div>
    <div class="d-flex gap-2">
        <a href="{{ route('employees.show', $employee) }}" class="btn btn-outline-secondary"><i class="bi bi-eye me-2"></i>View</a>
        <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back</a>
    </div>
</div>
<div class="row justify-content-center"><div class="col-lg-8">
<div class="card"><div class="card-header"><span class="card-title"><i class="bi bi-pencil me-2 text-warning"></i>Edit: {{ $employee->name }}</span></div>
<div class="card-body">
<form action="{{ route('employees.update', $employee) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Full Name <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $employee->name) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Email <span class="text-danger">*</span></label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $employee->email) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Phone <span class="text-danger">*</span></label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $employee->phone) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Role <span class="text-danger">*</span></label>
        <select name="role" class="form-select" required>
            @foreach(['manager','waiter','cashier','chef','host','cleaner'] as $r)
            <option value="{{ $r }}" {{ old('role', $employee->role) == $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Salary ($)</label>
        <div class="input-group">
            <span class="input-group-text">$</span>
            <input type="number" name="salary" class="form-control" value="{{ old('salary', $employee->salary) }}" step="0.01" min="0">
        </div>
    </div>
    <div class="col-md-4">
        <label class="form-label">Hire Date <span class="text-danger">*</span></label>
        <input type="date" name="hire_date" class="form-control" value="{{ old('hire_date', $employee->hire_date->format('Y-m-d')) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Status <span class="text-danger">*</span></label>
        <select name="status" class="form-select" required>
            <option value="active" {{ old('status', $employee->status) == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ old('status', $employee->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control" rows="2">{{ old('address', $employee->address) }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">Emergency Contact</label>
        <input type="text" name="emergency_contact" class="form-control" value="{{ old('emergency_contact', $employee->emergency_contact) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Photo</label>
        @if($employee->avatar)
        <div class="mb-2"><img src="{{ $employee->avatar_url }}" class="avatar avatar-lg"></div>
        @endif
        <input type="file" name="avatar" class="form-control" accept="image/*">
    </div>
    <div class="col-12 pt-2">
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-warning px-4"><i class="bi bi-check-lg me-2"></i>Update Employee</button>
            <a href="{{ route('employees.show', $employee) }}" class="btn btn-outline-secondary px-4">Cancel</a>
        </div>
    </div>
</div>
</form>
</div>
</div>
</div></div>
@endsection
