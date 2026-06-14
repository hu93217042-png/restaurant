<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> — <?php echo e(config('app.name', 'RestaurantMS')); ?></title>

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- ApexCharts -->
    <link href="https://cdn.jsdelivr.net/npm/apexcharts@3.44.0/dist/apexcharts.css" rel="stylesheet">

    <style>
        :root {
            --primary: #FF6B35;
            --primary-dark: #E85A25;
            --primary-light: #FF8C5A;
            --secondary: #2D3748;
            --accent: #F6AD55;
            --sidebar-bg: #1A202C;
            --sidebar-width: 260px;
            --sidebar-collapsed: 70px;
            --header-height: 64px;
            --border-radius: 12px;
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.06);
            --shadow-md: 0 4px 20px rgba(0,0,0,0.1);
            --shadow-lg: 0 8px 40px rgba(0,0,0,0.14);
            --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #F7F8FC;
            color: #2D3748;
            overflow-x: hidden;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            z-index: 1000;
            transition: var(--transition);
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,0.1) transparent;
        }
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-track { background: transparent; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 2px; }

        .sidebar.collapsed { width: var(--sidebar-collapsed); }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            text-decoration: none;
            min-height: var(--header-height);
        }
        .sidebar-brand .brand-icon {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            font-size: 18px;
        }
        .sidebar-brand .brand-text {
            font-size: 16px;
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
            white-space: nowrap;
        }
        .sidebar-brand .brand-sub {
            font-size: 10px;
            color: rgba(255,255,255,0.4);
            font-weight: 400;
        }

        .sidebar-section {
            padding: 12px 0 4px;
        }
        .sidebar-section-title {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.3);
            padding: 0 20px 8px;
            white-space: nowrap;
            overflow: hidden;
        }
        .sidebar.collapsed .sidebar-section-title { opacity: 0; }

        .sidebar-nav { padding: 0 8px; }
        .sidebar-item {
            margin-bottom: 2px;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            color: rgba(255,255,255,0.65);
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            transition: var(--transition);
            white-space: nowrap;
            overflow: hidden;
            position: relative;
        }
        .sidebar-link i {
            font-size: 18px;
            flex-shrink: 0;
            width: 22px;
            text-align: center;
        }
        .sidebar-link .nav-text { overflow: hidden; transition: var(--transition); }
        .sidebar-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.08);
        }
        .sidebar-link.active {
            color: #fff;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            box-shadow: 0 4px 15px rgba(255,107,53,0.35);
        }
        .sidebar-link .badge-dot {
            width: 8px; height: 8px;
            background: #48BB78;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .sidebar.collapsed .sidebar-link {
            justify-content: center;
            padding: 10px;
        }
        .sidebar.collapsed .nav-text,
        .sidebar.collapsed .sidebar-badge { display: none; }

        .sidebar-badge {
            margin-left: auto;
            font-size: 10px;
            padding: 2px 7px;
            border-radius: 20px;
            background: rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.7);
            flex-shrink: 0;
        }
        .sidebar-link.active .sidebar-badge {
            background: rgba(255,255,255,0.25);
            color: #fff;
        }

        .sidebar-footer {
            padding: 12px 8px;
            border-top: 1px solid rgba(255,255,255,0.08);
            margin-top: auto;
        }

        /* ===== MAIN LAYOUT ===== */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
        }
        .main-wrapper.expanded { margin-left: var(--sidebar-collapsed); }

        /* ===== HEADER ===== */
        .main-header {
            position: sticky;
            top: 0;
            z-index: 100;
            height: var(--header-height);
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0,0,0,0.06);
            display: flex;
            align-items: center;
            padding: 0 24px;
            gap: 16px;
        }
        .header-toggle {
            width: 36px; height: 36px;
            border: none;
            background: transparent;
            color: #4A5568;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            cursor: pointer;
            transition: var(--transition);
            flex-shrink: 0;
        }
        .header-toggle:hover { background: #F7FAFC; color: var(--primary); }

        .header-breadcrumb {
            flex: 1;
        }
        .header-breadcrumb .page-title {
            font-size: 18px;
            font-weight: 700;
            color: #1A202C;
            line-height: 1;
        }
        .header-breadcrumb .breadcrumb-trail {
            font-size: 12px;
            color: #A0AEC0;
            margin-top: 2px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .header-btn {
            width: 36px; height: 36px;
            border: none;
            background: transparent;
            color: #4A5568;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
        }
        .header-btn:hover { background: #F7FAFC; color: var(--primary); }
        .header-btn .notification-dot {
            position: absolute;
            top: 6px; right: 6px;
            width: 8px; height: 8px;
            background: #F56565;
            border-radius: 50%;
            border: 2px solid white;
        }

        .header-avatar {
            width: 36px; height: 36px;
            border-radius: 10px;
            object-fit: cover;
            cursor: pointer;
        }

        /* ===== CONTENT ===== */
        .main-content {
            padding: 24px;
            flex: 1;
        }

        /* ===== CARDS ===== */
        .card {
            background: #fff;
            border: 1px solid rgba(0,0,0,0.06);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }
        .card:hover { box-shadow: var(--shadow-md); }
        .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(0,0,0,0.06);
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .card-title {
            font-size: 15px;
            font-weight: 600;
            color: #1A202C;
            margin: 0;
        }
        .card-body { padding: 20px; }
        .card-footer {
            background: transparent;
            border-top: 1px solid rgba(0,0,0,0.06);
            padding: 12px 20px;
        }

        /* ===== STAT CARDS ===== */
        .stat-card {
            border-radius: var(--border-radius);
            padding: 20px;
            position: relative;
            overflow: hidden;
            color: white;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: -20px; right: -20px;
            width: 100px; height: 100px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        .stat-card::after {
            content: '';
            position: absolute;
            bottom: -30px; right: 20px;
            width: 80px; height: 80px;
            background: rgba(255,255,255,0.07);
            border-radius: 50%;
        }
        .stat-card .stat-icon {
            width: 48px; height: 48px;
            background: rgba(255,255,255,0.2);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            margin-bottom: 16px;
        }
        .stat-card .stat-value {
            font-size: 28px;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 6px;
        }
        .stat-card .stat-label {
            font-size: 13px;
            opacity: 0.85;
            font-weight: 500;
        }
        .stat-card .stat-trend {
            position: absolute;
            top: 20px; right: 20px;
            font-size: 12px;
            background: rgba(255,255,255,0.2);
            padding: 4px 8px;
            border-radius: 20px;
            font-weight: 600;
        }

        .stat-orange { background: linear-gradient(135deg, #FF6B35, #F97316); }
        .stat-blue { background: linear-gradient(135deg, #4299E1, #3B82F6); }
        .stat-green { background: linear-gradient(135deg, #48BB78, #10B981); }
        .stat-purple { background: linear-gradient(135deg, #9F7AEA, #8B5CF6); }
        .stat-pink { background: linear-gradient(135deg, #ED64A6, #EC4899); }
        .stat-teal { background: linear-gradient(135deg, #38B2AC, #14B8A6); }

        /* ===== TABLES ===== */
        .table-responsive { border-radius: 0 0 var(--border-radius) var(--border-radius); }
        .table { margin: 0; }
        .table th {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #718096;
            background: #F7FAFC;
            border-bottom: 1px solid #E2E8F0;
            padding: 12px 16px;
            white-space: nowrap;
        }
        .table td {
            padding: 14px 16px;
            vertical-align: middle;
            border-bottom: 1px solid #F0F4F8;
            font-size: 14px;
        }
        .table tbody tr:last-child td { border-bottom: none; }
        .table tbody tr:hover { background: #FAFBFF; }

        /* ===== BADGES ===== */
        .badge {
            font-size: 11px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
            letter-spacing: 0.3px;
        }

        /* ===== BUTTONS ===== */
        .btn {
            font-size: 14px;
            font-weight: 500;
            border-radius: 8px;
            padding: 8px 16px;
            transition: var(--transition);
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-color: var(--primary);
            color: white;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-dark), #D04A15);
            border-color: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(255,107,53,0.35);
        }
        .btn-sm { padding: 5px 12px; font-size: 13px; }
        .btn-icon {
            width: 36px; height: 36px;
            padding: 0;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 8px;
        }

        /* ===== FORMS ===== */
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #E2E8F0;
            font-size: 14px;
            padding: 10px 14px;
            transition: var(--transition);
            color: #2D3748;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(255,107,53,0.12);
        }
        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #4A5568;
            margin-bottom: 6px;
        }
        .input-group-text {
            background: #F7FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            color: #718096;
        }

        /* ===== AVATAR ===== */
        .avatar {
            width: 40px; height: 40px;
            border-radius: 10px;
            object-fit: cover;
            flex-shrink: 0;
        }
        .avatar-sm { width: 32px; height: 32px; border-radius: 8px; }
        .avatar-lg { width: 56px; height: 56px; border-radius: 14px; }
        .avatar-text {
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            font-size: 14px;
            color: white;
        }

        /* ===== STATUS INDICATORS ===== */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 20px;
        }
        .status-badge::before {
            content: '';
            width: 6px; height: 6px;
            border-radius: 50%;
            background: currentColor;
            flex-shrink: 0;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 12px;
        }
        .page-header .page-info h1 {
            font-size: 22px;
            font-weight: 700;
            color: #1A202C;
            margin: 0;
        }
        .page-header .page-info p {
            font-size: 14px;
            color: #718096;
            margin: 4px 0 0;
        }

        /* ===== ALERTS ===== */
        .alert {
            border: none;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 14px;
            font-weight: 500;
        }
        .alert-success { background: #F0FFF4; color: #276749; }
        .alert-danger { background: #FFF5F5; color: #9B2C2C; }
        .alert-warning { background: #FFFAF0; color: #7B341E; }
        .alert-info { background: #EBF8FF; color: #2C5282; }

        /* ===== PAGINATION ===== */
        .pagination .page-link {
            border-radius: 8px;
            margin: 0 2px;
            border: 1px solid #E2E8F0;
            color: #4A5568;
            font-size: 13px;
            font-weight: 500;
        }
        .pagination .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
        }
        .pagination .page-link:hover {
            background: #FFF5F2;
            color: var(--primary);
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        .empty-state .empty-icon {
            font-size: 64px;
            opacity: 0.15;
            margin-bottom: 16px;
        }
        .empty-state h4 { color: #2D3748; font-weight: 600; margin-bottom: 8px; }
        .empty-state p { color: #718096; font-size: 14px; }

        /* ===== SEARCH BOX ===== */
        .search-box {
            position: relative;
        }
        .search-box .search-icon {
            position: absolute;
            left: 12px; top: 50%;
            transform: translateY(-50%);
            color: #A0AEC0;
            font-size: 16px;
        }
        .search-box input {
            padding-left: 38px;
        }

        /* ===== TABLE FLOOR ===== */
        .table-floor-item {
            border: 2px solid #E2E8F0;
            border-radius: 12px;
            padding: 16px;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
        }
        .table-floor-item:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
        .table-floor-item.available { border-color: #48BB78; background: #F0FFF4; }
        .table-floor-item.reserved { border-color: #ECC94B; background: #FFFFF0; }
        .table-floor-item.occupied { border-color: #FC8181; background: #FFF5F5; }
        .table-floor-item.maintenance { border-color: #A0AEC0; background: #F7FAFC; }
        .table-floor-item .table-icon { font-size: 32px; margin-bottom: 8px; }
        .table-floor-item .table-num { font-size: 16px; font-weight: 700; color: #1A202C; }
        .table-floor-item .table-cap { font-size: 12px; color: #718096; margin-top: 2px; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.mobile-open { transform: translateX(0); }
            .main-wrapper { margin-left: 0 !important; }
            .main-content { padding: 16px; }
            .main-header { padding: 0 16px; }
        }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #CBD5E0; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #A0AEC0; }

        /* ===== TRANSITIONS ===== */
        .fade-in { animation: fadeIn 0.3s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }

        /* ===== PRINT ===== */
        @media print {
            .sidebar, .main-header, .no-print { display: none !important; }
            .main-wrapper { margin-left: 0 !important; }
            .main-content { padding: 0 !important; }
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <!-- SIDEBAR OVERLAY (mobile) -->
    <div class="sidebar-overlay d-lg-none" id="sidebarOverlay" onclick="toggleSidebar()" style="display:none!important; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:999;"></div>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <a href="<?php echo e(route('dashboard')); ?>" class="sidebar-brand">
            <div class="brand-icon">🍽️</div>
            <div class="nav-text">
                <div class="brand-text">RestaurantMS</div>
                <div class="brand-sub">Management System</div>
            </div>
        </a>

        <div class="sidebar-section">
            <div class="sidebar-section-title">Main</div>
            <nav class="sidebar-nav">
                <div class="sidebar-item">
                    <a href="<?php echo e(route('dashboard')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                        <i class="bi bi-speedometer2"></i>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </div>
            </nav>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-title">Operations</div>
            <nav class="sidebar-nav">
                <div class="sidebar-item">
                    <a href="<?php echo e(route('orders.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('orders.*') ? 'active' : ''); ?>">
                        <i class="bi bi-receipt"></i>
                        <span class="nav-text">Orders</span>
                    </a>
                </div>
                <div class="sidebar-item">
                    <a href="<?php echo e(route('reservations.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('reservations.*') ? 'active' : ''); ?>">
                        <i class="bi bi-calendar-check"></i>
                        <span class="nav-text">Reservations</span>
                    </a>
                </div>
                <div class="sidebar-item">
                    <a href="<?php echo e(route('tables.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('tables.*') ? 'active' : ''); ?>">
                        <i class="bi bi-grid-3x3"></i>
                        <span class="nav-text">Tables</span>
                    </a>
                </div>
            </nav>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-title">Catalog</div>
            <nav class="sidebar-nav">
                <div class="sidebar-item">
                    <a href="<?php echo e(route('menu.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('menu.*') ? 'active' : ''); ?>">
                        <i class="bi bi-journal-text"></i>
                        <span class="nav-text">Menu</span>
                    </a>
                </div>
                <div class="sidebar-item">
                    <a href="<?php echo e(route('customers.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('customers.*') ? 'active' : ''); ?>">
                        <i class="bi bi-people"></i>
                        <span class="nav-text">Customers</span>
                    </a>
                </div>
                <div class="sidebar-item">
                    <a href="<?php echo e(route('employees.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('employees.*') ? 'active' : ''); ?>">
                        <i class="bi bi-person-badge"></i>
                        <span class="nav-text">Employees</span>
                    </a>
                </div>
            </nav>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-title">Analytics</div>
            <nav class="sidebar-nav">
                <div class="sidebar-item">
                    <a href="<?php echo e(route('reports.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('reports.*') ? 'active' : ''); ?>">
                        <i class="bi bi-bar-chart-line"></i>
                        <span class="nav-text">Reports</span>
                    </a>
                </div>
            </nav>
        </div>

        <div class="sidebar-footer">
            <nav class="sidebar-nav">
                <div class="sidebar-item">
                    <a href="<?php echo e(route('profile.edit')); ?>" class="sidebar-link <?php echo e(request()->routeIs('profile.*') ? 'active' : ''); ?>">
                        <i class="bi bi-gear"></i>
                        <span class="nav-text">Settings</span>
                    </a>
                </div>
                <div class="sidebar-item">
                    <form action="<?php echo e(route('logout')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="sidebar-link w-100 border-0 text-start" style="background: none; cursor: pointer;">
                            <i class="bi bi-box-arrow-left"></i>
                            <span class="nav-text">Logout</span>
                        </button>
                    </form>
                </div>
            </nav>
        </div>
    </aside>

    <!-- MAIN WRAPPER -->
    <div class="main-wrapper" id="mainWrapper">
        <!-- HEADER -->
        <header class="main-header">
            <button class="header-toggle" onclick="toggleSidebar()" title="Toggle Sidebar">
                <i class="bi bi-list"></i>
            </button>

            <div class="header-breadcrumb">
                <div class="page-title"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></div>
                <div class="breadcrumb-trail"><?php echo $__env->yieldContent('breadcrumb', 'Home'); ?></div>
            </div>

            <div class="header-actions">
                <button class="header-btn" title="Notifications">
                    <i class="bi bi-bell"></i>
                    <span class="notification-dot"></span>
                </button>

                <div class="dropdown">
                    <img src="<?php echo e(auth()->user()->avatar_url); ?>"
                         alt="<?php echo e(auth()->user()->name); ?>"
                         class="header-avatar"
                         data-bs-toggle="dropdown"
                         style="cursor: pointer;">
                    <ul class="dropdown-menu dropdown-menu-end mt-1" style="border-radius: 12px; border: 1px solid #E2E8F0; box-shadow: var(--shadow-lg); min-width: 220px;">
                        <li>
                            <div class="px-3 py-2 border-bottom">
                                <div class="fw-600 text-dark" style="font-size: 14px; font-weight: 600;"><?php echo e(auth()->user()->name); ?></div>
                                <div style="font-size: 12px; color: #718096;"><?php echo e(auth()->user()->email); ?></div>
                                <span class="badge bg-<?php echo e(auth()->user()->role_color); ?> mt-1"><?php echo e(auth()->user()->role_label); ?></span>
                            </div>
                        </li>
                        <li><a class="dropdown-item" href="<?php echo e(route('profile.edit')); ?>"><i class="bi bi-person me-2"></i>Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="<?php echo e(route('logout')); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-left me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- CONTENT -->
        <main class="main-content fade-in">
            <?php if(session('success')): ?>
                <div class="alert alert-success d-flex align-items-center gap-2 mb-3" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2 mb-3" role="alert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <?php echo e(session('error')); ?>

                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger mb-3">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <strong>Please fix the following errors:</strong>
                    </div>
                    <ul class="mb-0 ps-3">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- ApexCharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.44.0/dist/apexcharts.min.js"></script>

    <script>
        // Sidebar Toggle
        let sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const wrapper = document.getElementById('mainWrapper');
            const overlay = document.getElementById('sidebarOverlay');

            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('mobile-open');
                overlay.style.display = sidebar.classList.contains('mobile-open') ? 'block' : 'none';
            } else {
                sidebarCollapsed = !sidebarCollapsed;
                sidebar.classList.toggle('collapsed', sidebarCollapsed);
                wrapper.classList.toggle('expanded', sidebarCollapsed);
                localStorage.setItem('sidebarCollapsed', sidebarCollapsed);
            }
        }

        // Apply saved state
        if (sidebarCollapsed && window.innerWidth > 768) {
            document.getElementById('sidebar').classList.add('collapsed');
            document.getElementById('mainWrapper').classList.add('expanded');
        }

        // Auto-dismiss alerts
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert?.close();
            });
        }, 5000);

        // CSRF Token for AJAX
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\TAIBA\Downloads\restaurant-management-system\restaurant-ms\resources\views/layouts/app.blade.php ENDPATH**/ ?>