@extends('layouts.app')
@section('title','Add Menu Item')
@section('page-title','Add Menu Item')
@section('breadcrumb','Home / Menu / Add Item')
@section('content')
<div class="page-header">
    <div class="page-info"><h1>Add Menu Item</h1><p>Add a new item to your restaurant menu</p></div>
    <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back</a>
</div>
<div class="row justify-content-center">
<div class="col-lg-8">
<div class="card">
<div class="card-header"><span class="card-title"><i class="bi bi-journal-plus me-2 text-primary"></i>New Menu Item</span></div>
<div class="card-body">
<form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data">
@csrf
<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Item Name <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g. Grilled Salmon" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Category <span class="text-danger">*</span></label>
        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">Select Category</option>
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3" placeholder="Describe the dish...">{{ old('description') }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label">Price ($) <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text">$</span>
            <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}" step="0.01" min="0" placeholder="0.00" required>
        </div>
        @error('price')<div class="text-danger" style="font-size:12px;">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Status <span class="text-danger">*</span></label>
        <select name="status" class="form-select" required>
            <option value="available" {{ old('status','available') == 'available' ? 'selected' : '' }}>Available</option>
            <option value="unavailable" {{ old('status') == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
            <option value="seasonal" {{ old('status') == 'seasonal' ? 'selected' : '' }}>Seasonal</option>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Preparation Time (min)</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-clock"></i></span>
            <input type="number" name="preparation_time" class="form-control" value="{{ old('preparation_time') }}" min="1" placeholder="15">
        </div>
    </div>
    <div class="col-md-6">
        <label class="form-label">Calories (kcal)</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-fire"></i></span>
            <input type="number" name="calories" class="form-control" value="{{ old('calories') }}" min="0" placeholder="350">
        </div>
    </div>
    <div class="col-md-6">
        <label class="form-label">Allergens</label>
        <input type="text" name="allergens" class="form-control" value="{{ old('allergens') }}" placeholder="e.g. Gluten, Dairy, Nuts">
    </div>
    <div class="col-12">
        <label class="form-label">Item Image</label>
        <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImg(this)">
        <div id="imagePreview" class="mt-2" style="display:none;">
            <img id="previewSrc" style="max-height:200px;border-radius:10px;object-fit:cover;">
        </div>
    </div>
    <div class="col-12">
        <div class="form-check form-switch">
            <input type="checkbox" name="is_featured" class="form-check-input" id="isFeatured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
            <label for="isFeatured" class="form-check-label fw-bold"><i class="bi bi-star-fill me-1 text-warning"></i>Featured Item (shown on dashboard)</label>
        </div>
    </div>
    <div class="col-12 pt-2">
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-2"></i>Save Item</button>
            <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
        </div>
    </div>
</div>
</form>
</div>
</div>
</div>
</div>
@push('scripts')
<script>
function previewImg(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('previewSrc').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
