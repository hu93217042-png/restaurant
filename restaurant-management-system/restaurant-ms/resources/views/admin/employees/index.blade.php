@extends('layouts.app')
@section('title', 'Employees')
@section('page-title', 'Employees')
@section('breadcrumb', 'Home / Employees')

@section('content')
<div class="page-header">
    <div class="page-info">
        <h1>Employee Management</h1>
        <p>Manage your restaurant staff members</p>
    </div>
    <a href="{{ route('employees.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Add Employee
    </a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:24px;color:var(--primary);font-weight:800;">{{ $stats['total'] }}</div>
            <div style="font-size:13px;color:#718096;">Total Staff</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:24px;color:#48BB78;font-weight:800;">{{ $stats['active'] }}</div>
            <div style="font-size:13px;color:#718096;">Active</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:24px;color:#4299E1;font-weight:800;">{{ $stats['by_role']['waiter'] ?? 0 }}</div>
            <div style="font-size:13px;color:#718096;">Waiters</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:24px;color:#ECC94B;font-weight:800;">{{ $stats['by_role']['chef'] ?? 0 }}</div>
            <div style="font-size:13px;color:#718096;">Chefs</div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form action="{{ route('employees.index') }}" method="GET">
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="search-box">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" name="search" class="form-control" placeholder="Search by name, email, phone..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="role" class="form-select">
                        <option value="">All Roles</option>
                        @foreach(['manager','waiter','cashier','chef','host','cleaner'] as $r)
                        <option value="{{ $r }}" {{ request('role') == $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
                </div>
                <div class="col-md-1">
                    <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary w-100"><i class="bi bi-x"></i></a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Employee Grid -->
@if($employees->count())
<div class="row g-3 mb-4">
    @foreach($employees as $emp)
    <div class="col-sm-6 col-xl-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-start gap-3 mb-3">
                    <img src="{{ $emp->avatar_url }}" class="avatar avatar-lg" alt="{{ $emp->name }}">
                    <div class="flex-grow-1 min-w-0">
                        <h6 class="fw-bold mb-1 text-truncate">{{ $emp->name }}</h6>
                        <span class="badge bg-{{ $emp->role_color }}-subtle text-{{ $emp->role_color }}" style="text-transform:capitalize;">
                            <i class="bi {{ $emp->role_icon }} me-1"></i>{{ $emp->role }}
                        </span>
                    </div>
                    <span class="badge bg-{{ $emp->status_color }}-subtle text-{{ $emp->status_color }}" style="text-transform:capitalize;">{{ $emp->status }}</span>
                </div>

                <div class="mb-3">
                    <div class="text-muted mb-1" style="font-size:13px;"><i class="bi bi-telephone me-1"></i>{{ $emp->phone }}</div>
                    <div class="text-muted text-truncate" style="font-size:12px;"><i class="bi bi-envelope me-1"></i>{{ $emp->email }}</div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <div class="text-center p-2 rounded" style="background:#F7FAFC;">
                            <div class="fw-bold" style="font-size:13px;">{{ $emp->years_of_service }}</div>
                            <div style="font-size:11px;color:#718096;">Service</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-2 rounded" style="background:#F7FAFC;">
                            <div class="fw-bold" style="font-size:13px;">${{ $emp->salary ? number_format($emp->salary,0) : '—' }}</div>
                            <div style="font-size:11px;color:#718096;">Salary</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('employees.show', $emp) }}" class="btn btn-sm btn-primary flex-grow-1">
                        <i class="bi bi-eye me-1"></i>View
                    </a>
                    <a href="{{ route('employees.edit', $emp) }}" class="btn btn-sm btn-outline-secondary btn-icon">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('employees.destroy', $emp) }}" method="POST" onsubmit="return confirm('Remove this employee?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger btn-icon">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
<div class="d-flex justify-content-center">{{ $employees->links() }}</div>
@else
<div class="card"><div class="card-body">
    <div class="empty-state">
        <div class="empty-icon">👔</div>
        <h4>No Employees Found</h4>
        <p>{{ request('search') ? 'No employees match your search.' : 'Start by adding your first employee.' }}</p>
        @if(!request('search'))
        <a href="{{ route('employees.create') }}" class="btn btn-primary mt-3"><i class="bi bi-plus-lg me-2"></i>Add First Employee</a>
        @endif
    </div>
</div></div>
@endif
@endsection
