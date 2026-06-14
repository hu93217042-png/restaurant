<?php $__env->startSection('title', 'Customers'); ?>
<?php $__env->startSection('page-title', 'Customers'); ?>
<?php $__env->startSection('breadcrumb', 'Home / Customers'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div class="page-info">
        <h1>Customers</h1>
        <p>Manage your restaurant customers</p>
    </div>
    <a href="<?php echo e(route('customers.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Add Customer
    </a>
</div>

<!-- Search -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form action="<?php echo e(route('customers.index')); ?>" method="GET">
            <div class="row g-2 align-items-center">
                <div class="col-md-8">
                    <div class="search-box">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" name="search" class="form-control" placeholder="Search by name, email, or phone..." value="<?php echo e(request('search')); ?>">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Search</button>
                </div>
                <div class="col-md-2">
                    <a href="<?php echo e(route('customers.index')); ?>" class="btn btn-outline-secondary w-100">Clear</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Customers Grid -->
<?php if($customers->count()): ?>
<div class="row g-3 mb-4">
    <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-sm-6 col-xl-4">
        <div class="card h-100" style="transition: all 0.2s;">
            <div class="card-body">
                <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="avatar avatar-lg avatar-text" style="background: linear-gradient(135deg, <?php echo e(['#FF6B35','#4299E1','#48BB78','#9F7AEA','#ED64A6','#ECC94B'][crc32($customer->full_name) % 6]); ?>, <?php echo e(['#E85A25','#3B82F6','#10B981','#8B5CF6','#EC4899','#D97706'][crc32($customer->full_name) % 6]); ?>);">
                        <?php echo e($customer->initials); ?>

                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <h6 class="fw-bold mb-1 text-truncate"><?php echo e($customer->full_name); ?></h6>
                        <div class="text-muted" style="font-size:13px;">
                            <i class="bi bi-telephone me-1"></i><?php echo e($customer->phone); ?>

                        </div>
                        <?php if($customer->email): ?>
                        <div class="text-muted text-truncate" style="font-size:12px;">
                            <i class="bi bi-envelope me-1"></i><?php echo e($customer->email); ?>

                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <div class="text-center p-2 rounded" style="background:#F7FAFC;">
                            <div class="fw-bold" style="color: var(--primary);"><?php echo e($customer->reservations_count); ?></div>
                            <div style="font-size:11px; color:#718096;">Reservations</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-2 rounded" style="background:#F7FAFC;">
                            <div class="fw-bold" style="color:#48BB78;"><?php echo e($customer->orders_count); ?></div>
                            <div style="font-size:11px; color:#718096;">Orders</div>
                        </div>
                    </div>
                </div>

                <?php if($customer->address): ?>
                <div class="text-muted mb-3" style="font-size:12px;">
                    <i class="bi bi-geo-alt me-1"></i><?php echo e(Str::limit($customer->address, 50)); ?>

                </div>
                <?php endif; ?>

                <div class="d-flex gap-2">
                    <a href="<?php echo e(route('customers.show', $customer)); ?>" class="btn btn-sm btn-primary flex-grow-1">
                        <i class="bi bi-eye me-1"></i>View
                    </a>
                    <a href="<?php echo e(route('customers.edit', $customer)); ?>" class="btn btn-sm btn-outline-secondary btn-icon">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="<?php echo e(route('customers.destroy', $customer)); ?>" method="POST" onsubmit="return confirm('Delete this customer?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-sm btn-outline-danger btn-icon">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="d-flex justify-content-center">
    <?php echo e($customers->links()); ?>

</div>
<?php else: ?>
<div class="card">
    <div class="card-body">
        <div class="empty-state">
            <div class="empty-icon">👥</div>
            <h4>No Customers Found</h4>
            <p><?php echo e(request('search') ? 'No customers match your search.' : 'Start by adding your first customer.'); ?></p>
            <?php if(!request('search')): ?>
            <a href="<?php echo e(route('customers.create')); ?>" class="btn btn-primary mt-3">
                <i class="bi bi-plus-lg me-2"></i>Add First Customer
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\TAIBA\Downloads\restaurant-management-system\restaurant-ms\resources\views/admin/customers/index.blade.php ENDPATH**/ ?>