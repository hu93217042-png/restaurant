<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?> — RestaurantMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #FF6B35;
            --primary-dark: #E85A25;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #1A202C 0%, #2D3748 50%, #1A202C 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }
        body::before {
            content: '';
            position: fixed;
            top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: radial-gradient(circle at 30% 40%, rgba(255,107,53,0.08) 0%, transparent 50%),
                        radial-gradient(circle at 70% 60%, rgba(99,179,237,0.05) 0%, transparent 50%);
            pointer-events: none;
        }
        .auth-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            width: 100%;
            max-width: 420px;
        }
        .auth-header {
            background: linear-gradient(135deg, #FF6B35, #F97316);
            padding: 32px;
            text-align: center;
            color: white;
        }
        .auth-header .brand-logo {
            font-size: 40px;
            margin-bottom: 12px;
        }
        .auth-header h1 {
            font-size: 22px;
            font-weight: 800;
            margin: 0 0 6px;
        }
        .auth-header p {
            font-size: 14px;
            opacity: 0.85;
            margin: 0;
        }
        .auth-body { padding: 32px; }
        .form-control {
            border-radius: 10px;
            border: 1.5px solid #E2E8F0;
            font-size: 14px;
            padding: 11px 14px;
            transition: all 0.2s;
        }
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(255,107,53,0.12);
        }
        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #4A5568;
            margin-bottom: 6px;
        }
        .btn-auth {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            color: white;
            font-size: 15px;
            font-weight: 600;
            padding: 12px;
            border-radius: 10px;
            width: 100%;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-auth:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(255,107,53,0.4);
        }
        .input-group-text {
            background: #F7FAFC;
            border: 1.5px solid #E2E8F0;
            border-radius: 10px;
            color: #A0AEC0;
        }
        .input-group .form-control { border-radius: 0 10px 10px 0; }
        .input-group .input-group-text { border-radius: 10px 0 0 10px; border-right: none; }
        .alert {
            border: none;
            border-radius: 10px;
            font-size: 13px;
            padding: 10px 14px;
        }
        .auth-footer {
            text-align: center;
            padding: 0 32px 28px;
            font-size: 14px;
            color: #718096;
        }
        .auth-footer a { color: var(--primary); text-decoration: none; font-weight: 600; }
        .demo-info {
            background: #EBF8FF;
            border-radius: 10px;
            padding: 14px;
            margin-top: 16px;
            font-size: 13px;
            color: #2C5282;
        }
        .demo-info .demo-title {
            font-weight: 700;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .demo-credential {
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
            border-bottom: 1px solid rgba(44,82,130,0.1);
        }
        .demo-credential:last-child { border-bottom: none; }
        .demo-credential .role { font-weight: 600; }
    </style>
</head>
<body>
    <div class="auth-card">
        <?php echo $__env->yieldContent('content'); ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\Users\TAIBA\Downloads\restaurant-management-system\restaurant-ms\resources\views/layouts/auth.blade.php ENDPATH**/ ?>