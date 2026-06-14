@extends('layouts.app')
@section('title', $customer->full_name)
@section('page-title', 'Customer Details')
@section('breadcrumb', 'Home / Customers / ' . $customer->full_name)

@section('content')
<div class="page-header">
    <div class="page-info">
        <h1>{{ $customer->full_name }}</h1>
        <p>Customer profile and history</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-2"></i>Edit
        </a>
        <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>
</div>

<div class="row g-3">
    <!-- Profile Card -->
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-body text-center py-4">
                <div class="avatar avatar-lg avatar-text mx-auto mb-3"
                     style="width:80px; height:80px; border-radius:20px; font-size:28px;
                            background: linear-gradient(135deg, #FF6B35, #F97316);">
                    {{ $customer->initials }}
                </div>
                <h5 class="fw-bold mb-1">{{ $customer->full_name }}</h5>
                <div class="text-muted mb-3" style="font-size:13px;">Customer</div>

                <div class="row g-2 text-center mb-3">
                    <div class="col-4">
                        <div class="fw-bold fs-5" style="color:var(--primary);">{{ $customer->reservations->count() }}</div>
                        <div style="font-size:11px; color:#718096;">Reservations</div>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold fs-5" style="color:#48BB78;">{{ $customer->orders->count() }}</div>
                        <div style="font-size:11px; color:#718096;">Orders</div>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold fs-5" style="color:#4299E1;">${{ number_format($customer->total_spent, 0) }}</div>
                        <div style="font-size:11px; color:#718096;">Spent</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><span class="card-title">Contact Info</span></div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#FFF5F2;border-radius:10px;color:var(--primary);">
                        <i class="bi bi-telephone"></i>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#718096;">Phone</div>
                        <div class="fw-bold" style="font-size:14px;">{{ $customer->phone }}</div>
                    </div>
                </div>
                @if($customer->email)
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#EBF8FF;border-radius:10px;color:#4299E1;">
                        <i class="bi bi-envelope"></i>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#718096;">Email</div>
                        <div class="fw-bold" style="font-size:13px;">{{ $customer->email }}</div>
                    </div>
                </div>
                @endif
                @if($customer->address)
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#F0FFF4;border-radius:10px;color:#48BB78;">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#718096;">Address</div>
                        <div class="fw-bold" style="font-size:13px;">{{ $customer->address }}</div>
                    </div>
                </div>
                @endif
                @if($customer->notes)
                <hr>
                <div>
                    <div style="font-size:11px;color:#718096;margin-bottom:4px;">Notes</div>
                    <div style="font-size:13px;">{{ $customer->notes }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- History -->
    <div class="col-lg-8">
        <!-- Recent Reservations -->
        <div class="card mb-3">
            <div class="card-header">
                <span class="card-title">Reservations History</span>
                <span class="badge bg-primary-subtle text-primary">{{ $customer->reservations->count() }} total</span>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>Table</th>
                            <th>Guests</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customer->reservations->take(5) as $res)
                        <tr>
                            <td>
                                <div class="fw-bold" style="font-size:13px;">{{ $res->reservation_date->format('M d, Y') }}</div>
                                <div class="text-muted" style="font-size:12px;">{{ date('g:i A', strtotime($res->reservation_time)) }}</div>
                            </td>
                            <td><span class="badge bg-secondary-subtle text-secondary">{{ $res->table?->table_number }}</span></td>
                            <td>{{ $res->party_size }} guests</td>
                            <td><span class="badge bg-{{ $res->status_color }}-subtle text-{{ $res->status_color }}" style="text-transform:capitalize;">{{ $res->status }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No reservations yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">Order History</span>
                <span class="badge bg-success-subtle text-success">{{ $customer->orders->count() }} total</span>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customer->orders->take(5) as $order)
                        <tr>
                            <td>
                                <a href="{{ route('orders.show', $order) }}" class="fw-bold text-decoration-none" style="color:var(--primary);">
                                    {{ $order->order_number }}
                                </a>
                            </td>
                            <td style="font-size:13px;">{{ $order->created_at->format('M d, Y') }}</td>
                            <td><span class="badge bg-secondary-subtle text-secondary">{{ $order->items->count() }} items</span></td>
                            <td class="fw-bold">${{ number_format($order->final_price, 2) }}</td>
                            <td><span class="badge bg-{{ $order->status_color }}-subtle text-{{ $order->status_color }}" style="text-transform:capitalize;">{{ $order->status }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">No orders yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
