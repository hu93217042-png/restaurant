@extends('layouts.app')
@section('title', 'Orders')
@section('page-title', 'Orders')
@section('breadcrumb', 'Home / Orders')

@section('content')
<div class="page-header">
    <div class="page-info">
        <h1>Orders Management</h1>
        <p>Track and manage all restaurant orders</p>
    </div>
    <a href="{{ route('orders.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>New Order
    </a>
</div>

<!-- Live Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:24px;color:#4299E1;font-weight:800;">{{ $stats['new'] }}</div>
            <div style="font-size:13px;color:#718096;">New Orders</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:24px;color:#ECC94B;font-weight:800;">{{ $stats['preparing'] }}</div>
            <div style="font-size:13px;color:#718096;">Preparing</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:24px;color:#48BB78;font-weight:800;">{{ $stats['ready'] }}</div>
            <div style="font-size:13px;color:#718096;">Ready</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:24px;color:var(--primary);font-weight:800;">${{ number_format($stats['today_revenue'], 0) }}</div>
            <div style="font-size:13px;color:#718096;">Today's Revenue</div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form action="{{ route('orders.index') }}" method="GET">
            <div class="row g-2 align-items-center">
                <div class="col-md-3">
                    <div class="search-box">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" name="search" class="form-control" placeholder="Search order #, customer..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        @foreach(['new','preparing','ready','delivered','cancelled'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }} style="text-transform:capitalize;">{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary w-100">Clear</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Orders Table -->
<div class="card">
    <div class="card-header">
        <span class="card-title">Orders List</span>
        <span class="badge bg-primary-subtle text-primary">{{ $orders->total() }} orders</span>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Table</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>
                        <a href="{{ route('orders.show', $order) }}" class="fw-bold text-decoration-none" style="color:var(--primary);">
                            {{ $order->order_number }}
                        </a>
                    </td>
                    <td>
                        <div class="fw-bold" style="font-size:13px;">{{ $order->customer?->full_name ?? 'Walk-in' }}</div>
                    </td>
                    <td><span class="badge bg-secondary-subtle text-secondary">{{ $order->table?->table_number }}</span></td>
                    <td><span class="badge bg-info-subtle text-info">{{ $order->items_count ?? '—' }} items</span></td>
                    <td class="fw-bold">${{ number_format($order->final_price, 2) }}</td>
                    <td>
                        <span class="badge bg-{{ $order->payment_status_color }}-subtle text-{{ $order->payment_status_color }}" style="text-transform:capitalize;">
                            {{ $order->payment_status }}
                        </span>
                    </td>
                    <td>
                        <select class="form-select form-select-sm" style="min-width:120px;" onchange="updateOrderStatus({{ $order->id }}, this.value)">
                            @foreach(['new','preparing','ready','delivered','cancelled'] as $s)
                            <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td style="font-size:12px;color:#718096;">{{ $order->created_at->diffForHumans() }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary btn-icon" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('orders.invoice', $order) }}" class="btn btn-sm btn-outline-secondary btn-icon" title="Invoice" target="_blank">
                                <i class="bi bi-receipt"></i>
                            </a>
                            @if(!in_array($order->status, ['delivered','cancelled']))
                            <form action="{{ route('orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Cancel this order?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger btn-icon" title="Cancel">
                                    <i class="bi bi-x"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-5">
                        <div class="empty-state">
                            <div class="empty-icon">🧾</div>
                            <h4>No Orders Found</h4>
                            <p>No orders match your current filters.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())
    <div class="card-footer">
        <div class="d-flex justify-content-center">{{ $orders->links() }}</div>
    </div>
    @endif
</div>

@push('scripts')
<script>
function updateOrderStatus(orderId, status) {
    fetch('/orders/' + orderId + '/status', {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({ status })
    }).then(r => r.json()).then(data => {
        if (data.success) {
            const toast = document.createElement('div');
            toast.className = 'alert alert-success position-fixed bottom-0 end-0 m-3';
            toast.style.cssText = 'z-index:9999;border-radius:10px;min-width:200px;';
            toast.innerHTML = '<i class="bi bi-check-circle me-2"></i>Status updated!';
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 2500);
        }
    });
}
</script>
@endpush
@endsection
