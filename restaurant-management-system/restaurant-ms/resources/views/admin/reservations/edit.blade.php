@extends('layouts.app')
@section('title','Edit Reservation')
@section('page-title','Edit Reservation')
@section('breadcrumb','Home / Reservations / Edit')
@section('content')
<div class="page-header">
    <div class="page-info"><h1>Edit Reservation</h1><p>Update reservation details</p></div>
    <a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back</a>
</div>
<div class="row justify-content-center"><div class="col-lg-7">
<div class="card"><div class="card-header"><span class="card-title"><i class="bi bi-pencil me-2 text-warning"></i>Edit Reservation #{{ $reservation->id }}</span></div>
<div class="card-body">
<form action="{{ route('reservations.update', $reservation) }}" method="POST">
@csrf @method('PUT')
<div class="row g-3">
    <div class="col-12">
        <label class="form-label">Customer <span class="text-danger">*</span></label>
        <select name="customer_id" class="form-select" required>
            @foreach($customers as $c)
            <option value="{{ $c->id }}" {{ old('customer_id', $reservation->customer_id) == $c->id ? 'selected' : '' }}>{{ $c->full_name }} — {{ $c->phone }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Table <span class="text-danger">*</span></label>
        <select name="table_id" class="form-select" required>
            @foreach($tables as $t)
            <option value="{{ $t->id }}" {{ old('table_id', $reservation->table_id) == $t->id ? 'selected' : '' }}>Table {{ $t->table_number }} ({{ $t->capacity }} seats)</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Party Size <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-people"></i></span>
            <input type="number" name="party_size" class="form-control" value="{{ old('party_size', $reservation->party_size) }}" min="1" required>
        </div>
    </div>
    <div class="col-md-6">
        <label class="form-label">Date <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-calendar"></i></span>
            <input type="date" name="reservation_date" class="form-control" value="{{ old('reservation_date', $reservation->reservation_date->format('Y-m-d')) }}" required>
        </div>
    </div>
    <div class="col-md-6">
        <label class="form-label">Time <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-clock"></i></span>
            <input type="time" name="reservation_time" class="form-control" value="{{ old('reservation_time', substr($reservation->reservation_time, 0, 5)) }}" required>
        </div>
    </div>
    <div class="col-12">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            @foreach(['pending','confirmed','completed','cancelled','no_show'] as $s)
            <option value="{{ $s }}" {{ old('status', $reservation->status) == $s ? 'selected' : '' }} style="text-transform:capitalize;">{{ ucfirst(str_replace('_',' ',$s)) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Special Requests</label>
        <textarea name="special_requests" class="form-control" rows="3">{{ old('special_requests', $reservation->special_requests) }}</textarea>
    </div>
    <div class="col-12 pt-2">
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-warning px-4"><i class="bi bi-check-lg me-2"></i>Update Reservation</button>
            <a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
        </div>
    </div>
</div>
</form>
</div>
</div>
</div></div>
@endsection
