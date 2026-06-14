@extends('layouts.app')
@section('title','Add Table')
@section('page-title','Add Table')
@section('breadcrumb','Home / Tables / Add')
@section('content')
<div class="page-header">
    <div class="page-info"><h1>Add New Table</h1><p>Add a new table to your restaurant floor</p></div>
    <a href="{{ route('tables.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back</a>
</div>
<div class="row justify-content-center"><div class="col-lg-6">
<div class="card"><div class="card-header"><span class="card-title"><i class="bi bi-plus-circle me-2 text-primary"></i>Table Details</span></div>
<div class="card-body">
<form action="{{ route('tables.store') }}" method="POST">
@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Table Number <span class="text-danger">*</span></label>
        <input type="text" name="table_number" class="form-control @error('table_number') is-invalid @enderror" value="{{ old('table_number') }}" placeholder="e.g. T01, B02" required>
        @error('table_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Capacity <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-people"></i></span>
            <input type="number" name="capacity" class="form-control @error('capacity') is-invalid @enderror" value="{{ old('capacity') }}" min="1" max="20" placeholder="4" required>
        </div>
    </div>
    <div class="col-12">
        <label class="form-label">Location</label>
        <select name="location" class="form-select">
            <option value="">Select Location...</option>
            @foreach(['Window','Center','Terrace','Bar','Private Room','Banquet Hall','Garden'] as $loc)
            <option value="{{ $loc }}" {{ old('location') == $loc ? 'selected' : '' }}>{{ $loc }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Notes</label>
        <textarea name="notes" class="form-control" rows="2" placeholder="Any notes about this table...">{{ old('notes') }}</textarea>
    </div>
    <div class="col-12 pt-2">
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-2"></i>Add Table</button>
            <a href="{{ route('tables.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
        </div>
    </div>
</div>
</form>
</div>
</div>
</div></div>
@endsection
