@extends('layouts.app')
@section('title', 'Menu Management')
@section('page-title', 'Menu Management')
@section('breadcrumb', 'Home / Menu')

@section('content')
<div class="page-header">
    <div class="page-info">
        <h1>Menu Management</h1>
        <p>Manage your restaurant menu items and categories</p>
    </div>
    <a href="{{ route('menu.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Add Menu Item
    </a>
</div>

<!-- Categories Summary -->
<div class="row g-2 mb-4">
    @foreach($categories->take(6) as $cat)
    <div class="col-6 col-md-4 col-lg-2">
        <a href="{{ route('menu.index', ['category' => $cat->id]) }}" class="text-decoration-none">
            <div class="card text-center py-3 {{ request('category') == $cat->id ? 'border-primary' : '' }}" style="transition:all 0.2s;">
                <div style="font-size:24px; margin-bottom:6px;"><i class="bi {{ $cat->icon ?? 'bi-grid' }}"></i></div>
                <div class="fw-bold" style="font-size:13px;">{{ $cat->name }}</div>
                <div class="text-muted" style="font-size:11px;">{{ $cat->menu_items_count ?? $cat->menuItems->count() }} items</div>
            </div>
        </a>
    </div>
    @endforeach
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form action="{{ route('menu.index') }}" method="GET">
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="search-box">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" name="search" class="form-control" placeholder="Search menu items..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
                        <option value="unavailable" {{ request('status') == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                        <option value="seasonal" {{ request('status') == 'seasonal' ? 'selected' : '' }}>Seasonal</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
                </div>
                <div class="col-md-1">
                    <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary w-100"><i class="bi bi-x"></i></a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Menu Items Grid -->
@if($items->count())
<div class="row g-3 mb-4">
    @foreach($items as $item)
    <div class="col-sm-6 col-xl-4">
        <div class="card h-100">
            <div class="position-relative">
                <img src="{{ $item->image_url }}" alt="{{ $item->name }}"
                     style="width:100%;height:180px;object-fit:cover;border-radius:12px 12px 0 0;"
                     onerror="this.src='https://via.placeholder.com/400x200/FF6B35/white?text={{ urlencode($item->name) }}'">
                <div class="position-absolute top-0 start-0 m-2">
                    <span class="badge bg-{{ $item->status_color }}" style="text-transform:capitalize;">
                        <i class="bi bi-circle-fill me-1" style="font-size:8px;"></i>{{ $item->status }}
                    </span>
                </div>
                @if($item->is_featured)
                <div class="position-absolute top-0 end-0 m-2">
                    <span class="badge bg-warning text-dark"><i class="bi bi-star-fill me-1"></i>Featured</span>
                </div>
                @endif
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h6 class="fw-bold mb-1">{{ $item->name }}</h6>
                        <span class="badge bg-secondary-subtle text-secondary" style="font-size:11px;">{{ $item->category?->name }}</span>
                    </div>
                    <div class="fw-bold fs-5" style="color:var(--primary);">${{ $item->price }}</div>
                </div>
                @if($item->description)
                <p class="text-muted mb-3" style="font-size:13px; line-height:1.4;">{{ Str::limit($item->description, 80) }}</p>
                @endif
                <div class="d-flex justify-content-between align-items-center mb-3" style="font-size:12px;color:#718096;">
                    @if($item->preparation_time)
                    <span><i class="bi bi-clock me-1"></i>{{ $item->preparation_time }} min</span>
                    @endif
                    @if($item->calories)
                    <span><i class="bi bi-fire me-1"></i>{{ $item->calories }} kcal</span>
                    @endif
                </div>
                <div class="d-flex gap-2">
                    <form action="{{ route('menu.toggle-status', $item) }}" method="POST" class="d-inline">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-sm {{ $item->status === 'available' ? 'btn-outline-warning' : 'btn-outline-success' }}" title="{{ $item->status === 'available' ? 'Mark Unavailable' : 'Mark Available' }}">
                            <i class="bi bi-{{ $item->status === 'available' ? 'toggle-on' : 'toggle-off' }}"></i>
                        </button>
                    </form>
                    <a href="{{ route('menu.edit', $item) }}" class="btn btn-sm btn-outline-secondary btn-icon">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('menu.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this item?')">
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
<div class="d-flex justify-content-center">{{ $items->links() }}</div>
@else
<div class="card"><div class="card-body">
    <div class="empty-state">
        <div class="empty-icon">🍽️</div>
        <h4>No Menu Items Found</h4>
        <p>{{ request('search') ? 'No items match your search.' : 'Start by adding your first menu item.' }}</p>
        @if(!request('search'))
        <a href="{{ route('menu.create') }}" class="btn btn-primary mt-3"><i class="bi bi-plus-lg me-2"></i>Add First Item</a>
        @endif
    </div>
</div></div>
@endif
@endsection
