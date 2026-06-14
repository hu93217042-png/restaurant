@extends('layouts.app')
@section('title','Order Details')
@section('page-title','Order Details')
@section('breadcrumb','Home / Orders / ' . $order->order_number)
@section('content')
<div class="page-header">
    <div class="page-info"><h1>{{ $order->order_number }}</h1><p>Order details and management</p></div>
    <div class="d-flex gap-2">
        <a href="{{ route('orders.invoice', $order) }}" class="btn btn-outline-secondary" target="_blank"><i class="bi bi-receipt me-2"></i>Invoice</a>
        <a href="{{ route('orders.edit', $order) }}" class="btn btn-warning"><i class="bi bi-pencil me-2"></i>Edit</a>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back</a>
    </div>
</div>
<div class="row g-3">
<div class="col-lg-8">
    <div class="card mb-3">
        <div class="card-header"><span class="card-title">Order Items</span></div>
        <div class="table-responsive">
        <table class="table">
        <thead><tr><th>Item</th><th>Category</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
        <tbody>
        @foreach($order->items as $item)
        <tr>
            <td class="fw-bold">{{ $item->menuItem?->name ?? 'N/A' }}</td>
            <td><span class="badge bg-secondary-subtle text-secondary" style="font-size:11px;">{{ $item->menuItem?->category?->name }}</span></td>
            <td>${{ $item->price }}</td>
            <td><span class="badge bg-primary-subtle text-primary">x{{ $item->quantity }}</span></td>
            <td class="fw-bold">${{ number_format($item->subtotal, 2) }}</td>
        </tr>
        @endforeach
        </tbody>
        <tfoot>
            <tr><td colspan="4" class="text-end text-muted">Subtotal</td><td class="fw-bold">${{ number_format($order->total_price, 2) }}</td></tr>
            <tr><td colspan="4" class="text-end text-muted">Tax (10%)</td><td>${{ number_format($order->tax, 2) }}</td></tr>
            @if($order->discount > 0)
            <tr><td colspan="4" class="text-end text-success">Discount</td><td class="text-success">-${{ number_format($order->discount, 2) }}</td></tr>
            @endif
            <tr style="font-size:16px;"><td colspan="4" class="text-end fw-bold">Total</td><td class="fw-bold" style="color:var(--primary);">${{ number_format($order->final_price, 2) }}</td></tr>
        </tfoot>
        </table>
        </div>
    </div>
    @if($order->notes)
    <div class="card mb-3">
        <div class="card-header"><span class="card-title">Notes</span></div>
        <div class="card-body">{{ $order->notes }}</div>
    </div>
    @endif
</div>
<div class="col-lg-4">
    <div class="card mb-3">
        <div class="card-header"><span class="card-title">Order Info</span></div>
        <div class="card-body">
            <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Status</span><span class="badge bg-{{ $order->status_color }}" style="text-transform:capitalize;">{{ $order->status }}</span></div>
            <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Payment</span><span class="badge bg-{{ $order->payment_status_color }}-subtle text-{{ $order->payment_status_color }}" style="text-transform:capitalize;">{{ $order->payment_status }}</span></div>
            <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Method</span><strong style="text-transform:capitalize;">{{ $order->payment_method }}</strong></div>
            <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Table</span><span class="badge bg-secondary-subtle text-secondary">{{ $order->table?->table_number }}</span></div>
            <div class="d-flex justify-content-between py-2"><span class="text-muted">Created</span><strong style="font-size:12px;">{{ $order->created_at->format('M d, Y g:i A') }}</strong></div>
        </div>
    </div>
    @if($order->customer)
    <div class="card mb-3">
        <div class="card-header"><span class="card-title">Customer</span></div>
        <div class="card-body">
            <div class="d-flex align-items-center gap-3 mb-2">
                <div class="avatar-sm avatar-text" style="background:linear-gradient(135deg,#FF6B35,#F97316);">{{ $order->customer->initials }}</div>
                <div>
                    <div class="fw-bold" style="font-size:13px;">{{ $order->customer->full_name }}</div>
                    <div class="text-muted" style="font-size:12px;">{{ $order->customer->phone }}</div>
                </div>
            </div>
            <a href="{{ route('customers.show', $order->customer) }}" class="btn btn-sm btn-outline-primary w-100 mt-1"><i class="bi bi-person me-1"></i>View Profile</a>
        </div>
    </div>
    @endif
    <div class="card">
        <div class="card-header"><span class="card-title">Update Status</span></div>
        <div class="card-body">
            <form action="{{ route('orders.update', $order) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Order Status</label>
                    <select name="status" class="form-select">
                        @foreach(['new','preparing','ready','delivered','cancelled'] as $s)
                        <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Payment Status</label>
                    <select name="payment_status" class="form-select">
                        @foreach(['pending','paid','refunded'] as $s)
                        <option value="{{ $s }}" {{ $order->payment_status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-check me-2"></i>Update</button>
            </form>
        </div>
    </div>
</div>
</div>
@endsection
