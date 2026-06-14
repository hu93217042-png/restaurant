@extends('layouts.app')
@section('title', 'New Order')
@section('page-title', 'New Order')
@section('breadcrumb', 'Home / Orders / New')

@push('styles')
<style>
.menu-item-card { cursor:pointer; transition:all 0.2s; border:2px solid transparent; }
.menu-item-card:hover { border-color:var(--primary); transform:translateY(-2px); box-shadow:0 4px 15px rgba(255,107,53,0.2); }
.menu-item-card.selected { border-color:var(--primary); background:#FFF5F2; }
.order-summary { position:sticky; top:calc(var(--header-height) + 16px); }
.cart-item { border-bottom:1px solid #F0F4F8; padding:10px 0; }
.cart-item:last-child { border-bottom:none; }
.qty-btn { width:28px;height:28px;border-radius:6px;border:1px solid #E2E8F0;background:#fff;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;font-weight:700;transition:all 0.15s; }
.qty-btn:hover { background:var(--primary);color:#fff;border-color:var(--primary); }
.category-pill { border:1px solid #E2E8F0;background:#fff;border-radius:20px;padding:6px 14px;font-size:13px;cursor:pointer;transition:all 0.15s;white-space:nowrap; }
.category-pill:hover,.category-pill.active { background:var(--primary);color:#fff;border-color:var(--primary); }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-info"><h1>New Order <span style="color:var(--primary);font-size:16px;" id="orderTableLabel"></span></h1><p>Point of Sale — Create a new order</p></div>
    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back</a>
</div>

<form action="{{ route('orders.store') }}" method="POST" id="orderForm">
@csrf
<div class="row g-3">
    <!-- LEFT: Menu Selection -->
    <div class="col-lg-8">
        <!-- Table & Customer Selection -->
        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Table <span class="text-danger">*</span></label>
                        <select name="table_id" class="form-select" required onchange="updateTableLabel(this)">
                            <option value="">Select Table...</option>
                            @foreach($tables as $t)
                            <option value="{{ $t->id }}">T{{ $t->table_number }} ({{ $t->capacity }} seats) — {{ $t->status }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Customer</label>
                        <select name="customer_id" class="form-select">
                            <option value="">Walk-in Customer</option>
                            @foreach($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Payment</label>
                        <select name="payment_method" class="form-select">
                            <option value="cash">💵 Cash</option>
                            <option value="card">💳 Card</option>
                            <option value="online">📱 Online</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Discount ($)</label>
                        <input type="number" name="discount" class="form-control" value="0" min="0" step="0.01" onchange="recalculate()">
                    </div>
                </div>
            </div>
        </div>

        <!-- Category Filter -->
        <div class="card mb-3">
            <div class="card-body py-3">
                <div class="d-flex gap-2 overflow-auto pb-1" id="categoryPills">
                    <div class="category-pill active" onclick="filterCategory('all', this)">All Items</div>
                    @foreach($categories as $cat)
                    @if($cat->menuItems->count())
                    <div class="category-pill" onclick="filterCategory({{ $cat->id }}, this)">
                        <i class="bi {{ $cat->icon ?? 'bi-grid' }} me-1"></i>{{ $cat->name }}
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Menu Items -->
        <div class="row g-2" id="menuItemsGrid">
            @foreach($categories as $cat)
                @foreach($cat->menuItems as $item)
                <div class="col-6 col-md-4 menu-item-wrapper" data-category="{{ $cat->id }}">
                    <div class="card menu-item-card" onclick="addToCart({{ $item->id }}, '{{ addslashes($item->name) }}', {{ $item->price }})">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="fw-bold" style="font-size:13px;line-height:1.3;">{{ $item->name }}</div>
                                <span class="badge bg-secondary-subtle text-secondary ms-1" style="font-size:10px;white-space:nowrap;">${{ $item->price }}</span>
                            </div>
                            <div class="text-muted" style="font-size:11px;">{{ $item->category?->name }}</div>
                            @if($item->preparation_time)
                            <div class="text-muted" style="font-size:11px;"><i class="bi bi-clock me-1"></i>{{ $item->preparation_time }}min</div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            @endforeach
        </div>
    </div>

    <!-- RIGHT: Order Summary -->
    <div class="col-lg-4">
        <div class="order-summary">
            <div class="card">
                <div class="card-header">
                    <span class="card-title"><i class="bi bi-cart3 me-2"></i>Order Summary</span>
                    <span class="badge bg-primary" id="cartCount">0 items</span>
                </div>
                <div class="card-body p-0">
                    <div id="cartItems" style="max-height:360px;overflow-y:auto;padding:16px;">
                        <div id="emptyCart" class="text-center py-4 text-muted">
                            <i class="bi bi-cart" style="font-size:32px;opacity:0.3;"></i>
                            <p style="font-size:13px;margin-top:8px;">Click items to add</p>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between mb-1" style="font-size:14px;">
                        <span class="text-muted">Subtotal</span>
                        <span id="subtotalDisplay">$0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1" style="font-size:14px;">
                        <span class="text-muted">Tax (10%)</span>
                        <span id="taxDisplay">$0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1" style="font-size:14px;">
                        <span class="text-muted">Discount</span>
                        <span id="discountDisplay" style="color:#48BB78;">-$0.00</span>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between fw-bold" style="font-size:18px;">
                        <span>Total</span>
                        <span style="color:var(--primary);" id="totalDisplay">$0.00</span>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mt-3" id="submitBtn" disabled>
                        <i class="bi bi-check-lg me-2"></i>Place Order
                    </button>
                    <input type="hidden" name="notes" id="orderNotes">
                </div>
            </div>
        </div>
    </div>
</div>
</form>

<!-- Hidden inputs container for order items -->
<div id="hiddenInputs"></div>

@push('scripts')
<script>
let cart = {};

function filterCategory(catId, el) {
    document.querySelectorAll('.category-pill').forEach(p => p.classList.remove('active'));
    el.classList.add('active');
    document.querySelectorAll('.menu-item-wrapper').forEach(item => {
        if (catId === 'all' || item.dataset.category == catId) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
}

function addToCart(id, name, price) {
    if (cart[id]) {
        cart[id].qty++;
    } else {
        cart[id] = { name, price, qty: 1 };
    }
    renderCart();
}

function updateQty(id, delta) {
    if (!cart[id]) return;
    cart[id].qty += delta;
    if (cart[id].qty <= 0) delete cart[id];
    renderCart();
}

function renderCart() {
    const container = document.getElementById('cartItems');
    const empty = document.getElementById('emptyCart');
    const keys = Object.keys(cart);

    if (keys.length === 0) {
        empty.style.display = 'block';
        container.innerHTML = '';
        container.appendChild(empty);
        document.getElementById('cartCount').textContent = '0 items';
        document.getElementById('submitBtn').disabled = true;
        updateHiddenInputs();
        recalculate();
        return;
    }

    empty.style.display = 'none';
    let total = 0;
    let itemCount = 0;
    let html = '';

    keys.forEach(id => {
        const item = cart[id];
        const subtotal = item.price * item.qty;
        total += subtotal;
        itemCount += item.qty;
        html += `
        <div class="cart-item">
            <div class="d-flex justify-content-between align-items-center">
                <div class="flex-grow-1">
                    <div style="font-size:13px;font-weight:600;">${item.name}</div>
                    <div style="font-size:12px;color:#718096;">$${item.price.toFixed(2)} each</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="qty-btn" onclick="updateQty(${id}, -1)">−</button>
                    <span style="font-weight:700;min-width:20px;text-align:center;">${item.qty}</span>
                    <button type="button" class="qty-btn" onclick="updateQty(${id}, 1)">+</button>
                    <span style="font-weight:700;color:var(--primary);min-width:50px;text-align:right;">$${subtotal.toFixed(2)}</span>
                </div>
            </div>
        </div>`;
    });

    container.innerHTML = html;
    document.getElementById('cartCount').textContent = itemCount + ' item' + (itemCount !== 1 ? 's' : '');
    document.getElementById('submitBtn').disabled = false;
    updateHiddenInputs();
    recalculate(total);
}

function recalculate(subtotal = null) {
    if (subtotal === null) {
        subtotal = Object.values(cart).reduce((s, i) => s + i.price * i.qty, 0);
    }
    const discount = parseFloat(document.querySelector('[name=discount]')?.value || 0);
    const tax = subtotal * 0.10;
    const total = subtotal + tax - discount;

    document.getElementById('subtotalDisplay').textContent = '$' + subtotal.toFixed(2);
    document.getElementById('taxDisplay').textContent = '$' + tax.toFixed(2);
    document.getElementById('discountDisplay').textContent = '-$' + discount.toFixed(2);
    document.getElementById('totalDisplay').textContent = '$' + Math.max(0, total).toFixed(2);
}

function updateHiddenInputs() {
    const form = document.getElementById('orderForm');
    form.querySelectorAll('.cart-hidden-input').forEach(el => el.remove());
    Object.keys(cart).forEach((id, idx) => {
        const qtyInput = document.createElement('input');
        qtyInput.type = 'hidden';
        qtyInput.name = `items[${idx}][menu_item_id]`;
        qtyInput.value = id;
        qtyInput.className = 'cart-hidden-input';
        form.appendChild(qtyInput);

        const priceInput = document.createElement('input');
        priceInput.type = 'hidden';
        priceInput.name = `items[${idx}][quantity]`;
        priceInput.value = cart[id].qty;
        priceInput.className = 'cart-hidden-input';
        form.appendChild(priceInput);
    });
}

function updateTableLabel(select) {
    const text = select.options[select.selectedIndex]?.text || '';
    document.getElementById('orderTableLabel').textContent = text ? '— ' + text : '';
}

document.querySelector('[name=discount]')?.addEventListener('input', () => recalculate());
</script>
@endpush
@endsection
