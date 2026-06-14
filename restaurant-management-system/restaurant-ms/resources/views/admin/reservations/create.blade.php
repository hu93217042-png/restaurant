@extends('layouts.app')
@section('title','New Reservation')
@section('page-title','New Reservation')
@section('breadcrumb','Home / Reservations / New')
@section('content')
<div class="page-header">
    <div class="page-info"><h1>New Reservation</h1><p>Book a table for a customer</p></div>
    <a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back</a>
</div>
<div class="row justify-content-center"><div class="col-lg-7">
<div class="card"><div class="card-header"><span class="card-title"><i class="bi bi-calendar-plus me-2 text-primary"></i>Reservation Details</span></div>
<div class="card-body">
<form action="{{ route('reservations.store') }}" method="POST">
@csrf
<div class="row g-3">
    <div class="col-12">
        <label class="form-label">Customer <span class="text-danger">*</span></label>
        <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
            <option value="">Select Customer...</option>
            @foreach($customers as $c)
            <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>{{ $c->full_name }} — {{ $c->phone }}</option>
            @endforeach
        </select>
        @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Table <span class="text-danger">*</span></label>
        <select name="table_id" class="form-select @error('table_id') is-invalid @enderror" required>
            <option value="">Select Table...</option>
            @foreach($tables as $t)
            <option value="{{ $t->id }}" {{ old('table_id') == $t->id ? 'selected' : '' }}>Table {{ $t->table_number }} ({{ $t->capacity }} seats) — {{ $t->location }}</option>
            @endforeach
        </select>
        @error('table_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Party Size <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-people"></i></span>
            <input type="number" name="party_size" class="form-control" value="{{ old('party_size', 2) }}" min="1" max="50" required>
        </div>
    </div>
    <div class="col-md-6">
        <label class="form-label">Reservation Date <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-calendar"></i></span>
            <input type="date" name="reservation_date" class="form-control @error('reservation_date') is-invalid @enderror" value="{{ old('reservation_date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required>
        </div>
        @error('reservation_date')<div class="text-danger" style="font-size:12px;">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Reservation Time <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-clock"></i></span>
            <input type="time" name="reservation_time" class="form-control @error('reservation_time') is-invalid @enderror" value="{{ old('reservation_time', '19:00') }}" required>
        </div>
    </div>
    <div class="col-12">
        <label class="form-label">Special Requests</label>
        <textarea name="special_requests" class="form-control" rows="3" placeholder="Birthday celebration, dietary requirements, etc.">{{ old('special_requests') }}</textarea>
    </div>
    <div class="col-12 pt-2">
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-2"></i>Create Reservation</button>
            <a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
        </div>
    </div>
</div>
</form>
</div>
</div>
</div></div>
@endsection
