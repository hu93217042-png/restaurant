@extends('layouts.app')
@section('title','Edit Table')
@section('page-title','Edit Table')
@section('breadcrumb','Home / Tables / Edit')
@section('content')
<div class="page-header">
    <div class="page-info"><h1>Edit Table {{ $table->table_number }}</h1><p>Update table information and status</p></div>
    <a href="{{ route('tables.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back</a>
</div>
<div class="row justify-content-center"><div class="col-lg-6">
<div class="card"><div class="card-header"><span class="card-title"><i class="bi bi-pencil me-2 text-warning"></i>Edit: {{ $table->table_number }}</span></div>
<div class="card-body">
<form action="{{ route('tables.update', $table) }}" method="POST">
@csrf @method('PUT')
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Table Number <span class="text-danger">*</span></label>
        <input type="text" name="table_number" class="form-control" value="{{ old('table_number', $table->table_number) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Capacity <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-people"></i></span>
            <input type="number" name="capacity" class="form-control" value="{{ old('capacity', $table->capacity) }}" min="1" max="20" required>
        </div>
    </div>
    <div class="col-md-6">
        <label class="form-label">Location</label>
        <select name="location" class="form-select">
            <option value="">Select Location...</option>
            @foreach(['Window','Center','Terrace','Bar','Private Room','Banquet Hall','Garden'] as $loc)
            <option value="{{ $loc }}" {{ old('location', $table->location) == $loc ? 'selected' : '' }}>{{ $loc }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            <option value="available" {{ old('status', $table->status) == 'available' ? 'selected' : '' }}>Available</option>
            <option value="reserved" {{ old('status', $table->status) == 'reserved' ? 'selected' : '' }}>Reserved</option>
            <option value="occupied" {{ old('status', $table->status) == 'occupied' ? 'selected' : '' }}>Occupied</option>
            <option value="maintenance" {{ old('status', $table->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Notes</label>
        <textarea name="notes" class="form-control" rows="2">{{ old('notes', $table->notes) }}</textarea>
    </div>
    <div class="col-12 pt-2">
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-warning px-4"><i class="bi bi-check-lg me-2"></i>Update Table</button>
            <a href="{{ route('tables.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
        </div>
    </div>
</div>
</form>
</div>
</div>
</div></div>
@endsection
