<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $order->order_number }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background:#f5f5f5; }
        .invoice-box { max-width:720px; margin:30px auto; background:#fff; padding:40px; border-radius:16px; box-shadow:0 4px 20px rgba(0,0,0,0.1); }
        .invoice-header { border-bottom:3px solid #FF6B35; padding-bottom:24px; margin-bottom:24px; }
        .brand { font-size:24px; font-weight:800; color:#FF6B35; }
        .invoice-number { font-size:28px; font-weight:800; color:#1A202C; }
        table th { background:#F7FAFC; }
        .total-row td { font-size:18px; font-weight:800; color:#FF6B35; }
        @media print {
            body { background:white; }
            .invoice-box { box-shadow:none; margin:0; border-radius:0; }
            .no-print { display:none!important; }
        }
    </style>
</head>
<body>
<div class="invoice-box">
    <div class="invoice-header d-flex justify-content-between align-items-start">
        <div>
            <div class="brand">🍽️ RestaurantMS</div>
            <div style="color:#718096;font-size:13px;margin-top:4px;">Premium Restaurant Management</div>
        </div>
        <div class="text-end">
            <div class="invoice-number">INVOICE</div>
            <div style="color:var(--primary,#FF6B35);font-weight:600;">{{ $order->order_number }}</div>
            <div style="font-size:13px;color:#718096;margin-top:4px;">{{ $order->created_at->format('F d, Y') }}</div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-6">
            <h6 class="text-muted mb-2" style="font-size:11px;text-transform:uppercase;letter-spacing:1px;">Bill To</h6>
            <div class="fw-bold">{{ $order->customer?->full_name ?? 'Walk-in Customer' }}</div>
            @if($order->customer?->phone)
            <div style="font-size:13px;color:#718096;">{{ $order->customer->phone }}</div>
            @endif
            @if($order->customer?->email)
            <div style="font-size:13px;color:#718096;">{{ $order->customer->email }}</div>
            @endif
        </div>
        <div class="col-6 text-end">
            <h6 class="text-muted mb-2" style="font-size:11px;text-transform:uppercase;letter-spacing:1px;">Details</h6>
            <div style="font-size:13px;"><strong>Table:</strong> {{ $order->table?->table_number }}</div>
            <div style="font-size:13px;"><strong>Payment:</strong> {{ ucfirst($order->payment_method) }}</div>
            <div style="font-size:13px;"><strong>Status:</strong>
                <span style="color:{{ $order->payment_status === 'paid' ? '#48BB78' : '#ECC94B' }};font-weight:600;">{{ ucfirst($order->payment_status) }}</span>
            </div>
            <div style="font-size:13px;"><strong>Served by:</strong> {{ $order->user?->name ?? 'Staff' }}</div>
        </div>
    </div>

    <table class="table table-bordered mb-4">
        <thead>
            <tr>
                <th style="width:50%;">Item</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Unit Price</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>
                    <div class="fw-bold">{{ $item->menuItem?->name }}</div>
                    <div style="font-size:12px;color:#718096;">{{ $item->menuItem?->category?->name }}</div>
                    @if($item->notes)
                    <div style="font-size:11px;color:#A0AEC0;font-style:italic;">Note: {{ $item->notes }}</div>
                    @endif
                </td>
                <td class="text-center">{{ $item->quantity }}</td>
                <td class="text-end">${{ number_format($item->price, 2) }}</td>
                <td class="text-end fw-bold">${{ number_format($item->subtotal, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-end">Subtotal</td>
                <td class="text-end fw-bold">${{ number_format($order->total_price, 2) }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-end">Tax (10%)</td>
                <td class="text-end">${{ number_format($order->tax, 2) }}</td>
            </tr>
            @if($order->discount > 0)
            <tr>
                <td colspan="3" class="text-end text-success">Discount</td>
                <td class="text-end text-success">-${{ number_format($order->discount, 2) }}</td>
            </tr>
            @endif
            <tr class="total-row">
                <td colspan="3" class="text-end">TOTAL</td>
                <td class="text-end">${{ number_format($order->final_price, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="text-center mt-4 pt-4 border-top">
        <div style="font-size:14px;color:#718096;">Thank you for dining with us! 🙏</div>
        <div style="font-size:12px;color:#A0AEC0;margin-top:4px;">Please come again</div>
    </div>

    <div class="text-center mt-4 no-print">
        <button onclick="window.print()" class="btn btn-primary me-2">
            <i class="bi bi-printer me-2"></i>Print Invoice
        </button>
        <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back to Order
        </a>
    </div>
</div>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</body>
</html>
