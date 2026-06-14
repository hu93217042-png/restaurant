@extends('layouts.app')
@section('title','Employee Details')
@section('page-title','Employee Details')
@section('breadcrumb','Home / Employees / ' . $employee->name)
@section('content')
<div class="page-header">
    <div class="page-info"><h1>{{ $employee->name }}</h1><p>Employee profile and details</p></div>
    <div class="d-flex gap-2">
        <a href="{{ route('employees.edit', $employee) }}" class="btn btn-warning"><i class="bi bi-pencil me-2"></i>Edit</a>
        <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back</a>
    </div>
</div>
<div class="row g-3">
<div class="col-md-4">
<div class="card text-center py-4">
    <img src="{{ $employee->avatar_url }}" class="avatar mx-auto mb-3" style="width:90px;height:90px;border-radius:20px;">
    <h5 class="fw-bold mb-1">{{ $employee->name }}</h5>
    <span class="badge bg-{{ $employee->role_color }}-subtle text-{{ $employee->role_color }} mb-2" style="text-transform:capitalize;">
        <i class="bi {{ $employee->role_icon }} me-1"></i>{{ $employee->role }}
    </span>
    <div><span class="badge bg-{{ $employee->status_color }}" style="text-transform:capitalize;">{{ $employee->status }}</span></div>
    <div class="row g-2 mx-3 mt-3">
        <div class="col-6"><div class="p-2 rounded" style="background:#F7FAFC;"><div class="fw-bold">{{ $employee->years_of_service }}</div><div style="font-size:11px;color:#718096;">Service</div></div></div>
        <div class="col-6"><div class="p-2 rounded" style="background:#F7FAFC;"><div class="fw-bold">${{ $employee->salary ? number_format($employee->salary,0) : '—' }}</div><div style="font-size:11px;color:#718096;">Salary/mo</div></div></div>
    </div>
</div>
</div>
<div class="col-md-8">
<div class="card">
<div class="card-header"><span class="card-title">Employee Information</span></div>
<div class="card-body">
    <div class="row g-3">
        <div class="col-md-6">
            <div class="text-muted" style="font-size:12px;">Email Address</div>
            <div class="fw-bold"><i class="bi bi-envelope me-2 text-muted"></i>{{ $employee->email }}</div>
        </div>
        <div class="col-md-6">
            <div class="text-muted" style="font-size:12px;">Phone Number</div>
            <div class="fw-bold"><i class="bi bi-telephone me-2 text-muted"></i>{{ $employee->phone }}</div>
        </div>
        <div class="col-md-6">
            <div class="text-muted" style="font-size:12px;">Hire Date</div>
            <div class="fw-bold"><i class="bi bi-calendar me-2 text-muted"></i>{{ $employee->hire_date->format('M d, Y') }}</div>
        </div>
        <div class="col-md-6">
            <div class="text-muted" style="font-size:12px;">Emergency Contact</div>
            <div class="fw-bold"><i class="bi bi-telephone-plus me-2 text-muted"></i>{{ $employee->emergency_contact ?? '—' }}</div>
        </div>
        @if($employee->address)
        <div class="col-12">
            <div class="text-muted" style="font-size:12px;">Address</div>
            <div class="fw-bold"><i class="bi bi-geo-alt me-2 text-muted"></i>{{ $employee->address }}</div>
        </div>
        @endif
    </div>
</div>
</div>
</div>
</div>
@endsection
