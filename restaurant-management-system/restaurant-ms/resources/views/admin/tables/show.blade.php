@extends('layouts.app')
@section('title','Table Details')
@section('page-title','Table Details')
@section('breadcrumb','Home / Tables / ' . $table->table_number)
@section('content')
<div class="page-header">
    <div class="page-info"><h1>Table {{ $table->table_number }}</h1><p>Table information and history</p></div>
    <div class="d-flex gap-2">
        <a href="{{ route('tables.edit', $table) }}" class="btn btn-warning"><i class="bi bi-pencil me-2"></i>Edit</a>
        <a href="{{ route('tables.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back</a>
    </div>
</div>
<div class="row g-3">
<div class="col-md-4">
<div class="card text-center py-4">
    <div style="font-size:64px; margin-bottom:12px;">🪑</div>
    <h4 class="fw-bold">{{ $table->table_number }}</h4>
    <span class="badge bg-{{ $table->status_color }} mb-3" style="font-size:14px; padding:8px 16px; text-transform:capitalize;">{{ $table->status }}</span>
    <div class="row g-2 mx-2">
        <div class="col-6"><div class="p-2 rounded" style="background:#F7FAFC;"><div class="fw-bold">{{ $table->capacity }}</div><div style="font-size:11px;color:#718096;">Capacity</div></div></div>
        <div class="col-6"><div class="p-2 rounded" style="background:#F7FAFC;"><div class="fw-bold">{{ $table->location ?? '—' }}</div><div style="font-size:11px;color:#718096;">Location</div></div></div>
    </div>
</div>
</div>
<div class="col-md-8">
<div class="card mb-3">
    <div class="card-header"><span class="card-title">Recent Orders</span></div>
    <div class="table-responsive">
    <table class="table">
    <thead><tr><th>Order #</th><th>Customer</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead>
    <tbody>
    @forelse($table->orders->take(5) as $order)
    <tr>
        <td><a href="{{ route('orders.show', $order) }}" class="fw-bold text-decoration-none" style="color:var(--primary);">{{ $order->order_number }}</a></td>
        <td>{{ $order->customer?->full_name ?? 'Walk-in' }}</td>
        <td class="fw-bold">${{ number_format($order->final_price, 2) }}</td>
        <td><span class="badge bg-{{ $order->status_color }}-subtle text-{{ $order->status_color }}" style="text-transform:capitalize;">{{ $order->status }}</span></td>
        <td style="font-size:12px;">{{ $order->created_at->format('M d, Y') }}</td>
    </tr>
    @empty
    <tr><td colspan="5" class="text-center text-muted py-3">No orders yet</td></tr>
    @endforelse
    </tbody>
    </table>
    </div>
</div>
<div class="card">
    <div class="card-header"><span class="card-title">Recent Reservations</span></div>
    <div class="table-responsive">
    <table class="table">
    <thead><tr><th>Customer</th><th>Date</th><th>Time</th><th>Guests</th><th>Status</th></tr></thead>
    <tbody>
    @forelse($table->reservations->take(5) as $res)
    <tr>
        <td class="fw-bold" style="font-size:13px;">{{ $res->customer?->full_name }}</td>
        <td style="font-size:13px;">{{ $res->reservation_date->format('M d, Y') }}</td>
        <td style="font-size:13px;">{{ date('g:i A', strtotime($res->reservation_time)) }}</td>
        <td>{{ $res->party_size }}</td>
        <td><span class="badge bg-{{ $res->status_color }}-subtle text-{{ $res->status_color }}" style="text-transform:capitalize;">{{ $res->status }}</span></td>
    </tr>
    @empty
    <tr><td colspan="5" class="text-center text-muted py-3">No reservations yet</td></tr>
    @endforelse
    </tbody>
    </table>
    </div>
</div>
</div>
</div>
@endsection
