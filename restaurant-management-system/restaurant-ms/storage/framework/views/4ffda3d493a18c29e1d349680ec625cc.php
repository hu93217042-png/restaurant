<?php $__env->startSection('title', 'Menu Management'); ?>
<?php $__env->startSection('page-title', 'Menu Management'); ?>
<?php $__env->startSection('breadcrumb', 'Home / Menu'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div class="page-info">
        <h1>Menu Management</h1>
        <p>Manage your restaurant menu items and categories</p>
    </div>
    <a href="<?php echo e(route('menu.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Add Menu Item
    </a>
</div>

<!-- Categories Summary -->
<div class="row g-2 mb-4">
    <?php $__currentLoopData = $categories->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-6 col-md-4 col-lg-2">
        <a href="<?php echo e(route('menu.index', ['category' => $cat->id])); ?>" class="text-decoration-none">
            <div class="card text-center py-3 <?php echo e(request('category') == $cat->id ? 'border-primary' : ''); ?>" style="transition:all 0.2s;">
                <div style="font-size:24px; margin-bottom:6px;"><i class="bi <?php echo e($cat->icon ?? 'bi-grid'); ?>"></i></div>
                <div class="fw-bold" style="font-size:13px;"><?php echo e($cat->name); ?></div>
                <div class="text-muted" style="font-size:11px;"><?php echo e($cat->menu_items_count ?? $cat->menuItems->count()); ?> items</div>
            </div>
        </a>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form action="<?php echo e(route('menu.index')); ?>" method="GET">
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="search-box">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" name="search" class="form-control" placeholder="Search menu items..." value="<?php echo e(request('search')); ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat->id); ?>" <?php echo e(request('category') == $cat->id ? 'selected' : ''); ?>><?php echo e($cat->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="available" <?php echo e(request('status') == 'available' ? 'selected' : ''); ?>>Available</option>
                        <option value="unavailable" <?php echo e(request('status') == 'unavailable' ? 'selected' : ''); ?>>Unavailable</option>
                        <option value="seasonal" <?php echo e(request('status') == 'seasonal' ? 'selected' : ''); ?>>Seasonal</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
                </div>
                <div class="col-md-1">
                    <a href="<?php echo e(route('menu.index')); ?>" class="btn btn-outline-secondary w-100"><i class="bi bi-x"></i></a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Menu Items Grid -->
<?php if($items->count()): ?>
<div class="row g-3 mb-4">
    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-sm-6 col-xl-4">
        <div class="card h-100">
            <div class="position-relative">
                <img src="<?php echo e($item->image_url); ?>" alt="<?php echo e($item->name); ?>"
                     style="width:100%;height:180px;object-fit:cover;border-radius:12px 12px 0 0;"
                     onerror="this.src='https://via.placeholder.com/400x200/FF6B35/white?text=<?php echo e(urlencode($item->name)); ?>'">
                <div class="position-absolute top-0 start-0 m-2">
                    <span class="badge bg-<?php echo e($item->status_color); ?>" style="text-transform:capitalize;">
                        <i class="bi bi-circle-fill me-1" style="font-size:8px;"></i><?php echo e($item->status); ?>

                    </span>
                </div>
                <?php if($item->is_featured): ?>
                <div class="position-absolute top-0 end-0 m-2">
                    <span class="badge bg-warning text-dark"><i class="bi bi-star-fill me-1"></i>Featured</span>
                </div>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h6 class="fw-bold mb-1"><?php echo e($item->name); ?></h6>
                        <span class="badge bg-secondary-subtle text-secondary" style="font-size:11px;"><?php echo e($item->category?->name); ?></span>
                    </div>
                    <div class="fw-bold fs-5" style="color:var(--primary);">$<?php echo e($item->price); ?></div>
                </div>
                <?php if($item->description): ?>
                <p class="text-muted mb-3" style="font-size:13px; line-height:1.4;"><?php echo e(Str::limit($item->description, 80)); ?></p>
                <?php endif; ?>
                <div class="d-flex justify-content-between align-items-center mb-3" style="font-size:12px;color:#718096;">
                    <?php if($item->preparation_time): ?>
                    <span><i class="bi bi-clock me-1"></i><?php echo e($item->preparation_time); ?> min</span>
                    <?php endif; ?>
                    <?php if($item->calories): ?>
                    <span><i class="bi bi-fire me-1"></i><?php echo e($item->calories); ?> kcal</span>
                    <?php endif; ?>
                </div>
                <div class="d-flex gap-2">
                    <form action="<?php echo e(route('menu.toggle-status', $item)); ?>" method="POST" class="d-inline">
                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <button type="submit" class="btn btn-sm <?php echo e($item->status === 'available' ? 'btn-outline-warning' : 'btn-outline-success'); ?>" title="<?php echo e($item->status === 'available' ? 'Mark Unavailable' : 'Mark Available'); ?>">
                            <i class="bi bi-<?php echo e($item->status === 'available' ? 'toggle-on' : 'toggle-off'); ?>"></i>
                        </button>
                    </form>
                    <a href="<?php echo e(route('menu.edit', $item)); ?>" class="btn btn-sm btn-outline-secondary btn-icon">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="<?php echo e(route('menu.destroy', $item)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this item?')">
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
<div class="d-flex justify-content-center"><?php echo e($items->links()); ?></div>
<?php else: ?>
<div class="card"><div class="card-body">
    <div class="empty-state">
        <div class="empty-icon">🍽️</div>
        <h4>No Menu Items Found</h4>
        <p><?php echo e(request('search') ? 'No items match your search.' : 'Start by adding your first menu item.'); ?></p>
        <?php if(!request('search')): ?>
        <a href="<?php echo e(route('menu.create')); ?>" class="btn btn-primary mt-3"><i class="bi bi-plus-lg me-2"></i>Add First Item</a>
        <?php endif; ?>
    </div>
</div></div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\TAIBA\Downloads\restaurant-management-system\restaurant-ms\resources\views/admin/menu/index.blade.php ENDPATH**/ ?>