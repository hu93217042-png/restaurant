<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>
<?php $__env->startSection('breadcrumb', 'Home / Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<!-- STAT CARDS -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-orange">
            <div class="stat-icon"><i class="bi bi-currency-dollar"></i></div>
            <div class="stat-value">$<?php echo e(number_format($stats['daily_revenue'], 0)); ?></div>
            <div class="stat-label">Today's Revenue</div>
            <div class="stat-trend">📈 Today</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-blue">
            <div class="stat-icon"><i class="bi bi-receipt"></i></div>
            <div class="stat-value"><?php echo e($stats['total_orders_today']); ?></div>
            <div class="stat-label">Orders Today</div>
            <div class="stat-trend">🍽️ Active</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-green">
            <div class="stat-icon"><i class="bi bi-calendar-check"></i></div>
            <div class="stat-value"><?php echo e($stats['total_reservations_today']); ?></div>
            <div class="stat-label">Reservations Today</div>
            <div class="stat-trend">⏳ Pending: <?php echo e($stats['pending_reservations']); ?></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-purple">
            <div class="stat-icon"><i class="bi bi-people"></i></div>
            <div class="stat-value"><?php echo e($stats['total_customers']); ?></div>
            <div class="stat-label">Total Customers</div>
            <div class="stat-trend">👥 Total</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-teal">
            <div class="stat-icon"><i class="bi bi-grid-3x3"></i></div>
            <div class="stat-value"><?php echo e($stats['active_tables']); ?></div>
            <div class="stat-label">Tables Occupied</div>
            <div class="stat-trend">✅ Available: <?php echo e($stats['available_tables']); ?></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-pink">
            <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
            <div class="stat-value">$<?php echo e(number_format($stats['monthly_revenue'], 0)); ?></div>
            <div class="stat-label">Monthly Revenue</div>
            <div class="stat-trend">📅 This Month</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-orange">
            <div class="stat-icon"><i class="bi bi-person-badge"></i></div>
            <div class="stat-value"><?php echo e($stats['total_employees']); ?></div>
            <div class="stat-label">Active Employees</div>
            <div class="stat-trend">👔 Staff</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-blue">
            <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
            <div class="stat-value"><?php echo e($stats['pending_reservations']); ?></div>
            <div class="stat-label">Pending Reservations</div>
            <div class="stat-trend">⚡ Action Needed</div>
        </div>
    </div>
</div>

<!-- CHARTS ROW -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <span class="card-title">Revenue (Last 7 Days)</span>
                <span class="badge bg-primary-subtle text-primary">Weekly</span>
            </div>
            <div class="card-body">
                <div id="revenueChart" style="height: 260px;"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <span class="card-title">Orders by Status</span>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <div id="ordersDonut" style="width: 100%; height: 240px;"></div>
            </div>
        </div>
    </div>
</div>

<!-- TABLES ROW -->
<div class="row g-3">
    <!-- Recent Orders -->
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                <span class="card-title">Recent Orders</span>
                <a href="<?php echo e(route('orders.index')); ?>" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Table</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <a href="<?php echo e(route('orders.show', $order)); ?>" class="fw-600 text-decoration-none" style="font-weight: 600; color: var(--primary);">
                                    <?php echo e($order->order_number); ?>

                                </a>
                            </td>
                            <td><?php echo e($order->customer?->full_name ?? 'Walk-in'); ?></td>
                            <td><span class="badge bg-secondary-subtle text-secondary"><?php echo e($order->table?->table_number); ?></span></td>
                            <td class="fw-bold">$<?php echo e(number_format($order->final_price, 2)); ?></td>
                            <td>
                                <span class="badge bg-<?php echo e($order->status_color); ?>-subtle text-<?php echo e($order->status_color); ?>" style="text-transform: capitalize;">
                                    <?php echo e($order->status); ?>

                                </span>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No orders yet today</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Today's Reservations -->
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                <span class="card-title">Today's Reservations</span>
                <a href="<?php echo e(route('reservations.index')); ?>" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Time</th>
                            <th>Guests</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $todayReservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $res): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="fw-bold" style="font-size:13px;"><?php echo e($res->customer?->full_name); ?></td>
                            <td style="font-size:13px;"><?php echo e(date('g:i A', strtotime($res->reservation_time))); ?></td>
                            <td><span class="badge bg-info-subtle text-info"><?php echo e($res->party_size); ?> guests</span></td>
                            <td>
                                <span class="badge bg-<?php echo e($res->status_color); ?>-subtle text-<?php echo e($res->status_color); ?>" style="text-transform: capitalize; font-size: 11px;">
                                    <?php echo e($res->status); ?>

                                </span>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">No reservations today</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Popular Items -->
<div class="row g-3 mt-0">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <span class="card-title">🏆 Most Popular Items</span>
                <a href="<?php echo e(route('reports.menu')); ?>" class="btn btn-sm btn-outline-primary">Full Report</a>
            </div>
            <div class="card-body">
                <?php $__currentLoopData = $popularItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="d-flex align-items-center gap-3 mb-3 <?php echo e(!$loop->last ? 'pb-3 border-bottom' : ''); ?>">
                    <div class="d-flex align-items-center justify-content-center fw-bold" style="width:28px; height:28px; background:<?php echo e(['#FF6B35','#F6AD55','#68D391','#63B3ED','#B794F4'][$i]); ?>20; border-radius:8px; color:<?php echo e(['#FF6B35','#F6AD55','#48BB78','#4299E1','#9F7AEA'][$i]); ?>; font-size:13px;">
                        <?php echo e($i + 1); ?>

                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-bold" style="font-size:14px;"><?php echo e($item->name); ?></div>
                        <div style="font-size:12px; color:#718096;"><?php echo e($item->category?->name); ?></div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold" style="color: var(--primary);">$<?php echo e($item->price); ?></div>
                        <div style="font-size:12px; color:#718096;"><?php echo e($item->total_ordered ?? 0); ?> orders</div>
                    </div>
                    <div style="width: 100px;">
                        <div class="progress" style="height: 6px; border-radius: 3px;">
                            <?php $maxOrdered = $popularItems->max('total_ordered') ?: 1; ?>
                            <div class="progress-bar" style="width: <?php echo e((($item->total_ordered ?? 0) / $maxOrdered) * 100); ?>%; background: <?php echo e(['#FF6B35','#F6AD55','#48BB78','#4299E1','#9F7AEA'][$i]); ?>;"></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if($popularItems->isEmpty()): ?>
                <div class="text-center text-muted py-4">No order data yet</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
// Revenue Chart
const revenueData = <?php echo json_encode($revenueChart, 15, 512) ?>;
const revenueChart = new ApexCharts(document.getElementById('revenueChart'), {
    series: [{
        name: 'Revenue',
        data: revenueData.map(d => parseFloat(d.revenue) || 0)
    }],
    chart: { type: 'area', height: 260, toolbar: { show: false }, sparkline: { enabled: false } },
    colors: ['#FF6B35'],
    fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05, stops: [0, 100] } },
    stroke: { curve: 'smooth', width: 2.5 },
    xaxis: { categories: revenueData.map(d => d.date), axisBorder: { show: false }, axisTicks: { show: false } },
    yaxis: { labels: { formatter: v => '$' + v.toFixed(0) } },
    grid: { borderColor: '#F0F4F8', strokeDashArray: 4 },
    dataLabels: { enabled: false },
    tooltip: { y: { formatter: v => '$' + v.toFixed(2) } }
});
revenueChart.render();

// Orders Donut
const ordersStatus = <?php echo json_encode($ordersByStatus, 15, 512) ?>;
const statusLabels = Object.keys(ordersStatus).map(s => s.charAt(0).toUpperCase() + s.slice(1));
const statusValues = Object.values(ordersStatus);
const statusColors = { new: '#4299E1', preparing: '#ECC94B', ready: '#68D391', delivered: '#48BB78', cancelled: '#FC8181' };

if (statusValues.length > 0) {
    const donut = new ApexCharts(document.getElementById('ordersDonut'), {
        series: statusValues,
        labels: statusLabels,
        chart: { type: 'donut', height: 240, toolbar: { show: false } },
        colors: Object.keys(ordersStatus).map(s => statusColors[s] || '#A0AEC0'),
        plotOptions: { pie: { donut: { size: '65%', labels: { show: true, total: { show: true, label: 'Total Orders', fontSize: '12px', color: '#718096' } } } } },
        legend: { position: 'bottom', fontSize: '12px' },
        dataLabels: { enabled: false }
    });
    donut.render();
} else {
    document.getElementById('ordersDonut').innerHTML = '<div class="text-center text-muted py-5">No order data</div>';
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\TAIBA\Downloads\restaurant-management-system\restaurant-ms\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>