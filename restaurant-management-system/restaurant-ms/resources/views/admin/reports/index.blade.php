@extends('layouts.app')
@section('title', 'Reports')
@section('page-title', 'Reports & Analytics')
@section('breadcrumb', 'Home / Reports')

@section('content')
<div class="page-header">
    <div class="page-info">
        <h1>Reports & Analytics</h1>
        <p>Business intelligence and performance reports</p>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-orange">
            <div class="stat-icon"><i class="bi bi-cash-coin"></i></div>
            <div class="stat-value">${{ number_format($summary['daily_revenue'], 0) }}</div>
            <div class="stat-label">Today's Revenue</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-green">
            <div class="stat-icon"><i class="bi bi-graph-up"></i></div>
            <div class="stat-value">${{ number_format($summary['monthly_revenue'], 0) }}</div>
            <div class="stat-label">Monthly Revenue</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-blue">
            <div class="stat-icon"><i class="bi bi-receipt"></i></div>
            <div class="stat-value">{{ $summary['monthly_orders'] }}</div>
            <div class="stat-label">Orders This Month</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-purple">
            <div class="stat-icon"><i class="bi bi-people"></i></div>
            <div class="stat-value">{{ $summary['new_customers_month'] }}</div>
            <div class="stat-label">New Customers</div>
        </div>
    </div>
</div>

<!-- Report Cards -->
<div class="row g-3">
    <div class="col-md-6 col-lg-3">
        <a href="{{ route('reports.sales') }}" class="text-decoration-none">
            <div class="card h-100 text-center py-4" style="transition:all 0.2s;">
                <div style="font-size:36px;margin-bottom:12px;">📊</div>
                <h6 class="fw-bold mb-1">Sales Reports</h6>
                <p class="text-muted mb-0" style="font-size:13px;">Daily, weekly & monthly revenue analysis</p>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-lg-3">
        <a href="{{ route('reports.reservations') }}" class="text-decoration-none">
            <div class="card h-100 text-center py-4" style="transition:all 0.2s;">
                <div style="font-size:36px;margin-bottom:12px;">📅</div>
                <h6 class="fw-bold mb-1">Reservation Reports</h6>
                <p class="text-muted mb-0" style="font-size:13px;">Booking trends and status breakdown</p>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-lg-3">
        <a href="{{ route('reports.customers') }}" class="text-decoration-none">
            <div class="card h-100 text-center py-4" style="transition:all 0.2s;">
                <div style="font-size:36px;margin-bottom:12px;">👥</div>
                <h6 class="fw-bold mb-1">Customer Statistics</h6>
                <p class="text-muted mb-0" style="font-size:13px;">Top customers and growth trends</p>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-lg-3">
        <a href="{{ route('reports.menu') }}" class="text-decoration-none">
            <div class="card h-100 text-center py-4" style="transition:all 0.2s;">
                <div style="font-size:36px;margin-bottom:12px;">🍽️</div>
                <h6 class="fw-bold mb-1">Menu Performance</h6>
                <p class="text-muted mb-0" style="font-size:13px;">Most ordered dishes & revenue analysis</p>
            </div>
        </a>
    </div>
</div>

<div class="row g-3 mt-3">
    <div class="col-md-6">
        <div class="card text-center py-3">
            <div style="font-size:24px;font-weight:800;color:var(--primary);">{{ $summary['daily_orders'] }}</div>
            <div style="font-size:13px;color:#718096;">Orders Today</div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-center py-3">
            <div style="font-size:24px;font-weight:800;color:#4299E1;">{{ $summary['total_reservations_month'] }}</div>
            <div style="font-size:13px;color:#718096;">Reservations This Month</div>
        </div>
    </div>
</div>
@endsection
