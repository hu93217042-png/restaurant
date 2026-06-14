@extends('layouts.app')
@section('title','Edit Menu Item')
@section('page-title','Edit Menu Item')
@section('breadcrumb','Home / Menu / Edit')
@section('content')
<div class="page-header">
    <div class="page-info"><h1>Edit Menu Item</h1><p>Update menu item details</p></div>
    <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back</a>
</div>
<div class="row justify-content-center">
<div class="col-lg-8">
<div class="card">
<div class="card-header"><span class="card-title"><i class="bi bi-pencil me-2 text-warning"></i>Edit: {{ $menu->name }}</span></div>
<div class="card-body">
<form action="{{ route('menu.update', $menu) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Item Name <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $menu->name) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Category <span class="text-danger">*</span></label>
        <select name="category_id" class="form-select" required>
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ old('category_id', $menu->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description', $menu->description) }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label">Price ($) <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text">$</span>
            <input type="number" name="price" class="form-control" value="{{ old('price', $menu->price) }}" step="0.01" min="0" required>
        </div>
    </div>
    <div class="col-md-4">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            <option value="available" {{ old('status', $menu->status) == 'available' ? 'selected' : '' }}>Available</option>
            <option value="unavailable" {{ old('status', $menu->status) == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
            <option value="seasonal" {{ old('status', $menu->status) == 'seasonal' ? 'selected' : '' }}>Seasonal</option>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Preparation Time (min)</label>
        <input type="number" name="preparation_time" class="form-control" value="{{ old('preparation_time', $menu->preparation_time) }}" min="1">
    </div>
    <div class="col-md-6">
        <label class="form-label">Calories (kcal)</label>
        <input type="number" name="calories" class="form-control" value="{{ old('calories', $menu->calories) }}" min="0">
    </div>
    <div class="col-md-6">
        <label class="form-label">Allergens</label>
        <input type="text" name="allergens" class="form-control" value="{{ old('allergens', $menu->allergens) }}">
    </div>
    <div class="col-12">
        <label class="form-label">Item Image</label>
        @if($menu->image)
        <div class="mb-2">
            <img src="{{ $menu->image_url }}" style="max-height:150px;border-radius:10px;object-fit:cover;">
            <div style="font-size:12px;color:#718096;margin-top:4px;">Current image. Upload a new one to replace.</div>
        </div>
        @endif
        <input type="file" name="image" class="form-control" accept="image/*">
    </div>
    <div class="col-12">
        <div class="form-check form-switch">
            <input type="checkbox" name="is_featured" class="form-check-input" id="isFeatured" value="1" {{ old('is_featured', $menu->is_featured) ? 'checked' : '' }}>
            <label for="isFeatured" class="form-check-label fw-bold"><i class="bi bi-star-fill me-1 text-warning"></i>Featured Item</label>
        </div>
    </div>
    <div class="col-12 pt-2">
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-warning px-4"><i class="bi bi-check-lg me-2"></i>Update Item</button>
            <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
        </div>
    </div>
</div>
</form>
</div>
</div>
</div>
</div>
@endsection
