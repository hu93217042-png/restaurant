@extends('layouts.app')
@section('title','Reservation Details')
@section('page-title','Reservation Details')
@section('breadcrumb','Home / Reservations / Details')
@section('content')
<div class="page-header">
    <div class="page-info"><h1>Reservation #{{ $reservation->id }}</h1><p>Full reservation information</p></div>
    <div class="d-flex gap-2">
        <a href="{{ route('reservations.edit', $reservation) }}" class="btn btn-warning"><i class="bi bi-pencil me-2"></i>Edit</a>
        <a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back</a>
    </div>
</div>
<div class="row g-3">
<div class="col-md-5">
<div class="card mb-3">
<div class="card-header"><span class="card-title">Reservation Info</span></div>
<div class="card-body">
    <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Status</span><span class="badge bg-{{ $reservation->status_color }}" style="text-transform:capitalize;">{{ $reservation->status }}</span></div>
    <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Date</span><strong>{{ $reservation->reservation_date->format('D, M d, Y') }}</strong></div>
    <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Time</span><strong>{{ date('g:i A', strtotime($reservation->reservation_time)) }}</strong></div>
    <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Table</span><span class="badge bg-secondary-subtle text-secondary">{{ $reservation->table?->table_number }}</span></div>
    <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Capacity</span><strong>{{ $reservation->table?->capacity }} seats</strong></div>
    <div class="d-flex justify-content-between py-2"><span class="text-muted">Party Size</span><strong>{{ $reservation->party_size }} guests</strong></div>
    @if($reservation->special_requests)
    <div class="pt-3 border-top mt-2">
        <div class="text-muted mb-1" style="font-size:12px;">Special Requests</div>
        <div style="font-size:14px;">{{ $reservation->special_requests }}</div>
    </div>
    @endif
</div>
</div>
<div class="card">
<div class="card-header"><span class="card-title">Quick Actions</span></div>
<div class="card-body d-grid gap-2">
    @if($reservation->status === 'pending')
    <form action="{{ route('reservations.update-status', $reservation) }}" method="POST">
        @csrf @method('PATCH')
        <input type="hidden" name="status" value="confirmed">
        <button type="submit" class="btn btn-success w-100"><i class="bi bi-check-circle me-2"></i>Confirm Reservation</button>
    </form>
    @endif
    @if(in_array($reservation->status, ['pending','confirmed']))
    <form action="{{ route('reservations.update-status', $reservation) }}" method="POST">
        @csrf @method('PATCH')
        <input type="hidden" name="status" value="completed">
        <button type="submit" class="btn btn-info text-white w-100"><i class="bi bi-check-all me-2"></i>Mark Completed</button>
    </form>
    <form action="{{ route('reservations.update-status', $reservation) }}" method="POST">
        @csrf @method('PATCH')
        <input type="hidden" name="status" value="cancelled">
        <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Cancel this reservation?')"><i class="bi bi-x-circle me-2"></i>Cancel</button>
    </form>
    @endif
</div>
</div>
</div>
<div class="col-md-7">
<div class="card">
<div class="card-header"><span class="card-title">Customer Information</span></div>
<div class="card-body">
    @if($reservation->customer)
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="avatar-lg avatar-text" style="background:linear-gradient(135deg,#FF6B35,#F97316);">{{ $reservation->customer->initials }}</div>
        <div>
            <h5 class="fw-bold mb-1">{{ $reservation->customer->full_name }}</h5>
            <div class="text-muted" style="font-size:13px;"><i class="bi bi-telephone me-1"></i>{{ $reservation->customer->phone }}</div>
            @if($reservation->customer->email)
            <div class="text-muted" style="font-size:13px;"><i class="bi bi-envelope me-1"></i>{{ $reservation->customer->email }}</div>
            @endif
        </div>
    </div>
    <div class="row g-2">
        <div class="col-4 text-center p-2 rounded" style="background:#F7FAFC;">
            <div class="fw-bold" style="color:var(--primary);">{{ $reservation->customer->reservations->count() }}</div>
            <div style="font-size:11px;color:#718096;">Total Reservations</div>
        </div>
        <div class="col-4 text-center p-2 rounded" style="background:#F7FAFC;">
            <div class="fw-bold" style="color:#48BB78;">{{ $reservation->customer->orders->count() }}</div>
            <div style="font-size:11px;color:#718096;">Total Orders</div>
        </div>
        <div class="col-4 text-center p-2 rounded" style="background:#F7FAFC;">
            <div class="fw-bold" style="color:#4299E1;">${{ number_format($reservation->customer->total_spent, 0) }}</div>
            <div style="font-size:11px;color:#718096;">Total Spent</div>
        </div>
    </div>
    <div class="mt-3">
        <a href="{{ route('customers.show', $reservation->customer) }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-person me-2"></i>View Customer Profile
        </a>
    </div>
    @endif
</div>
</div>
</div>
</div>
@endsection
