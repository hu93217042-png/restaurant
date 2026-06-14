@extends('layouts.app')
@section('title', 'Reservations')
@section('page-title', 'Reservations')
@section('breadcrumb', 'Home / Reservations')

@section('content')
<div class="page-header">
    <div class="page-info">
        <h1>Reservations</h1>
        <p>Manage table reservations and bookings</p>
    </div>
    <a href="{{ route('reservations.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>New Reservation
    </a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:24px;color:#ECC94B;font-weight:800;">{{ $stats['pending'] }}</div>
            <div style="font-size:13px;color:#718096;">Pending</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:24px;color:#48BB78;font-weight:800;">{{ $stats['confirmed'] }}</div>
            <div style="font-size:13px;color:#718096;">Confirmed</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:24px;color:var(--primary);font-weight:800;">{{ $stats['today'] }}</div>
            <div style="font-size:13px;color:#718096;">Today</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:24px;color:#4299E1;font-weight:800;">{{ $reservations->total() }}</div>
            <div style="font-size:13px;color:#718096;">Total</div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form action="{{ route('reservations.index') }}" method="GET">
            <div class="row g-2 align-items-center">
                <div class="col-md-3">
                    <div class="search-box">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" name="search" class="form-control" placeholder="Search customer..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <input type="date" name="date" class="form-control" value="{{ request('date') }}" placeholder="Filter by date">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary w-100">Clear</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Reservations Table -->
<div class="card">
    <div class="card-header">
        <span class="card-title">Reservations List</span>
        <span class="badge bg-primary-subtle text-primary">{{ $reservations->total() }} total</span>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Date & Time</th>
                    <th>Table</th>
                    <th>Party Size</th>
                    <th>Status</th>
                    <th>Special Requests</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservations as $res)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar-sm avatar-text" style="background: linear-gradient(135deg,#FF6B35,#F97316);">
                                {{ $res->customer?->initials ?? '?' }}
                            </div>
                            <div>
                                <div class="fw-bold" style="font-size:13px;">{{ $res->customer?->full_name }}</div>
                                <div class="text-muted" style="font-size:11px;">{{ $res->customer?->phone }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="fw-bold" style="font-size:13px;">{{ $res->reservation_date->format('M d, Y') }}</div>
                        <div class="text-muted" style="font-size:12px;">{{ date('g:i A', strtotime($res->reservation_time)) }}</div>
                    </td>
                    <td><span class="badge bg-secondary-subtle text-secondary">{{ $res->table?->table_number }}</span></td>
                    <td><i class="bi bi-people me-1 text-muted"></i>{{ $res->party_size }} guests</td>
                    <td>
                        <span class="badge bg-{{ $res->status_color }}" style="text-transform:capitalize;">
                            <i class="bi {{ $res->status_icon }} me-1" style="font-size:10px;"></i>{{ $res->status }}
                        </span>
                    </td>
                    <td>
                        @if($res->special_requests)
                        <span class="text-muted" style="font-size:12px;">{{ Str::limit($res->special_requests, 30) }}</span>
                        @else
                        <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            @if($res->status === 'pending')
                            <form action="{{ route('reservations.update-status', $res) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="confirmed">
                                <button type="submit" class="btn btn-sm btn-success btn-icon" title="Confirm">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                            </form>
                            @endif
                            <a href="{{ route('reservations.show', $res) }}" class="btn btn-sm btn-outline-primary btn-icon" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('reservations.edit', $res) }}" class="btn btn-sm btn-outline-secondary btn-icon" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if(!in_array($res->status, ['cancelled', 'completed']))
                            <form action="{{ route('reservations.destroy', $res) }}" method="POST" onsubmit="return confirm('Cancel this reservation?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger btn-icon" title="Cancel">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <div class="empty-state">
                            <div class="empty-icon">📅</div>
                            <h4>No Reservations Found</h4>
                            <p>{{ request()->hasAny(['search','date','status']) ? 'No reservations match your filters.' : 'No upcoming reservations.' }}</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($reservations->hasPages())
    <div class="card-footer">
        <div class="d-flex justify-content-center">{{ $reservations->links() }}</div>
    </div>
    @endif
</div>
@endsection
