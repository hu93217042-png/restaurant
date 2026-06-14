<?php $__env->startSection('title', 'Orders'); ?>
<?php $__env->startSection('page-title', 'Orders'); ?>
<?php $__env->startSection('breadcrumb', 'Home / Orders'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div class="page-info">
        <h1>Orders Management</h1>
        <p>Track and manage all restaurant orders</p>
    </div>
    <a href="<?php echo e(route('orders.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>New Order
    </a>
</div>

<!-- Live Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:24px;color:#4299E1;font-weight:800;"><?php echo e($stats['new']); ?></div>
            <div style="font-size:13px;color:#718096;">New Orders</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:24px;color:#ECC94B;font-weight:800;"><?php echo e($stats['preparing']); ?></div>
            <div style="font-size:13px;color:#718096;">Preparing</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:24px;color:#48BB78;font-weight:800;"><?php echo e($stats['ready']); ?></div>
            <div style="font-size:13px;color:#718096;">Ready</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:24px;color:var(--primary);font-weight:800;">$<?php echo e(number_format($stats['today_revenue'], 0)); ?></div>
            <div style="font-size:13px;color:#718096;">Today's Revenue</div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form action="<?php echo e(route('orders.index')); ?>" method="GET">
            <div class="row g-2 align-items-center">
                <div class="col-md-3">
                    <div class="search-box">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" name="search" class="form-control" placeholder="Search order #, customer..." value="<?php echo e(request('search')); ?>">
                    </div>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <?php $__currentLoopData = ['new','preparing','ready','delivered','cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s); ?>" <?php echo e(request('status') == $s ? 'selected' : ''); ?> style="text-transform:capitalize;"><?php echo e(ucfirst($s)); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="date" class="form-control" value="<?php echo e(request('date')); ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
                </div>
                <div class="col-md-2">
                    <a href="<?php echo e(route('orders.index')); ?>" class="btn btn-outline-secondary w-100">Clear</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Orders Table -->
<div class="card">
    <div class="card-header">
        <span class="card-title">Orders List</span>
        <span class="badge bg-primary-subtle text-primary"><?php echo e($orders->total()); ?> orders</span>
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
                <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <a href="<?php echo e(route('orders.show', $order)); ?>" class="fw-bold text-decoration-none" style="color:var(--primary);">
                            <?php echo e($order->order_number); ?>

                        </a>
                    </td>
                    <td>
                        <div class="fw-bold" style="font-size:13px;"><?php echo e($order->customer?->full_name ?? 'Walk-in'); ?></div>
                    </td>
                    <td><span class="badge bg-secondary-subtle text-secondary"><?php echo e($order->table?->table_number); ?></span></td>
                    <td><span class="badge bg-info-subtle text-info"><?php echo e($order->items_count ?? '—'); ?> items</span></td>
                    <td class="fw-bold">$<?php echo e(number_format($order->final_price, 2)); ?></td>
                    <td>
                        <span class="badge bg-<?php echo e($order->payment_status_color); ?>-subtle text-<?php echo e($order->payment_status_color); ?>" style="text-transform:capitalize;">
                            <?php echo e($order->payment_status); ?>

                        </span>
                    </td>
                    <td>
                        <select class="form-select form-select-sm" style="min-width:120px;" onchange="updateOrderStatus(<?php echo e($order->id); ?>, this.value)">
                            <?php $__currentLoopData = ['new','preparing','ready','delivered','cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($s); ?>" <?php echo e($order->status === $s ? 'selected' : ''); ?>><?php echo e(ucfirst($s)); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </td>
                    <td style="font-size:12px;color:#718096;"><?php echo e($order->created_at->diffForHumans()); ?></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="<?php echo e(route('orders.show', $order)); ?>" class="btn btn-sm btn-outline-primary btn-icon" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="<?php echo e(route('orders.invoice', $order)); ?>" class="btn btn-sm btn-outline-secondary btn-icon" title="Invoice" target="_blank">
                                <i class="bi bi-receipt"></i>
                            </a>
                            <?php if(!in_array($order->status, ['delivered','cancelled'])): ?>
                            <form action="<?php echo e(route('orders.destroy', $order)); ?>" method="POST" onsubmit="return confirm('Cancel this order?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger btn-icon" title="Cancel">
                                    <i class="bi bi-x"></i>
                                </button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="9" class="text-center py-5">
                        <div class="empty-state">
                            <div class="empty-icon">🧾</div>
                            <h4>No Orders Found</h4>
                            <p>No orders match your current filters.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($orders->hasPages()): ?>
    <div class="card-footer">
        <div class="d-flex justify-content-center"><?php echo e($orders->links()); ?></div>
    </div>
    <?php endif; ?>
</div>

<?php $__env->startPush('scripts'); ?>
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
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\TAIBA\Downloads\restaurant-management-system\restaurant-ms\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>