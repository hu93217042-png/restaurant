@extends('layouts.app')
@section('title','Edit Order')
@section('page-title','Edit Order')
@section('breadcrumb','Home / Orders / Edit')
@section('content')
<div class="page-header">
    <div class="page-info"><h1>Edit Order {{ $order->order_number }}</h1><p>Update order status and details</p></div>
    <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back</a>
</div>
<div class="row g-3">
<div class="col-lg-7">
<div class="card">
<div class="card-header"><span class="card-title">Order Items (Read-only)</span></div>
<div class="table-responsive">
<table class="table">
<thead><tr><th>Item</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
<tbody>
@foreach($order->items as $item)
<tr>
    <td class="fw-bold">{{ $item->menuItem?->name }}</td>
    <td>${{ $item->price }}</td>
    <td>{{ $item->quantity }}</td>
    <td class="fw-bold">${{ number_format($item->subtotal, 2) }}</td>
</tr>
@endforeach
</tbody>
</table>
</div>
</div>
</div>
<div class="col-lg-5">
<div class="card">
<div class="card-header"><span class="card-title"><i class="bi bi-pencil me-2 text-warning"></i>Update Order</span></div>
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
<div class="mb-3">
    <label class="form-label">Discount ($)</label>
    <input type="number" name="discount" class="form-control" value="{{ $order->discount }}" step="0.01" min="0">
</div>
<div class="mb-3">
    <label class="form-label">Notes</label>
    <textarea name="notes" class="form-control" rows="3">{{ $order->notes }}</textarea>
</div>
<button type="submit" class="btn btn-warning w-100"><i class="bi bi-check-lg me-2"></i>Update Order</button>
</form>
</div>
</div>
</div>
</div>
@endsection
