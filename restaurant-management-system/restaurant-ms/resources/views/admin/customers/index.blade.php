@extends('layouts.app')
@section('title', 'Customers')
@section('page-title', 'Customers')
@section('breadcrumb', 'Home / Customers')

@section('content')
<div class="page-header">
    <div class="page-info">
        <h1>Customers</h1>
        <p>Manage your restaurant customers</p>
    </div>
    <a href="{{ route('customers.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Add Customer
    </a>
</div>

<!-- Search -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form action="{{ route('customers.index') }}" method="GET">
            <div class="row g-2 align-items-center">
                <div class="col-md-8">
                    <div class="search-box">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" name="search" class="form-control" placeholder="Search by name, email, or phone..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Search</button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary w-100">Clear</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Customers Grid -->
@if($customers->count())
<div class="row g-3 mb-4">
    @foreach($customers as $customer)
    <div class="col-sm-6 col-xl-4">
        <div class="card h-100" style="transition: all 0.2s;">
            <div class="card-body">
                <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="avatar avatar-lg avatar-text" style="background: linear-gradient(135deg, {{ ['#FF6B35','#4299E1','#48BB78','#9F7AEA','#ED64A6','#ECC94B'][crc32($customer->full_name) % 6] }}, {{ ['#E85A25','#3B82F6','#10B981','#8B5CF6','#EC4899','#D97706'][crc32($customer->full_name) % 6] }});">
                        {{ $customer->initials }}
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <h6 class="fw-bold mb-1 text-truncate">{{ $customer->full_name }}</h6>
                        <div class="text-muted" style="font-size:13px;">
                            <i class="bi bi-telephone me-1"></i>{{ $customer->phone }}
                        </div>
                        @if($customer->email)
                        <div class="text-muted text-truncate" style="font-size:12px;">
                            <i class="bi bi-envelope me-1"></i>{{ $customer->email }}
                        </div>
                        @endif
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <div class="text-center p-2 rounded" style="background:#F7FAFC;">
                            <div class="fw-bold" style="color: var(--primary);">{{ $customer->reservations_count }}</div>
                            <div style="font-size:11px; color:#718096;">Reservations</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-2 rounded" style="background:#F7FAFC;">
                            <div class="fw-bold" style="color:#48BB78;">{{ $customer->orders_count }}</div>
                            <div style="font-size:11px; color:#718096;">Orders</div>
                        </div>
                    </div>
                </div>

                @if($customer->address)
                <div class="text-muted mb-3" style="font-size:12px;">
                    <i class="bi bi-geo-alt me-1"></i>{{ Str::limit($customer->address, 50) }}
                </div>
                @endif

                <div class="d-flex gap-2">
                    <a href="{{ route('customers.show', $customer) }}" class="btn btn-sm btn-primary flex-grow-1">
                        <i class="bi bi-eye me-1"></i>View
                    </a>
                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-outline-secondary btn-icon">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('Delete this customer?')">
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

<div class="d-flex justify-content-center">
    {{ $customers->links() }}
</div>
@else
<div class="card">
    <div class="card-body">
        <div class="empty-state">
            <div class="empty-icon">👥</div>
            <h4>No Customers Found</h4>
            <p>{{ request('search') ? 'No customers match your search.' : 'Start by adding your first customer.' }}</p>
            @if(!request('search'))
            <a href="{{ route('customers.create') }}" class="btn btn-primary mt-3">
                <i class="bi bi-plus-lg me-2"></i>Add First Customer
            </a>
            @endif
        </div>
    </div>
</div>
@endif
@endsection
