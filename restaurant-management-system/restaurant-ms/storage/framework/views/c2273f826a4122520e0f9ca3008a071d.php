<?php $__env->startSection('title', 'Login'); ?>

<?php $__env->startSection('content'); ?>
<div class="auth-header">
    <div class="brand-logo">🍽️</div>
    <h1>RestaurantMS</h1>
    <p>Sign in to your account</p>
</div>

<div class="auth-body">
    <?php if(session('success')): ?>
        <div class="alert alert-success mb-3">
            <i class="bi bi-check-circle me-2"></i><?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>
    <?php if(session('status')): ?>
        <div class="alert alert-info mb-3"><?php echo e(session('status')); ?></div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger mb-3">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div><i class="bi bi-exclamation-circle me-1"></i><?php echo e($error); ?></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('login.post')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       value="<?php echo e(old('email')); ?>" placeholder="admin@restaurant.com" required autofocus>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required id="passwordInput">
                <button type="button" class="btn btn-outline-secondary" style="border-radius:0 10px 10px 0; border-color: #E2E8F0;" onclick="togglePass()">
                    <i class="bi bi-eye" id="eyeIcon"></i>
                </button>
            </div>
        </div>

        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="form-check">
                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                <label for="remember" class="form-check-label" style="font-size:13px; color:#718096;">Remember me</label>
            </div>
            <a href="<?php echo e(route('password.request')); ?>" style="font-size:13px; color: var(--primary); text-decoration: none; font-weight: 600;">
                Forgot password?
            </a>
        </div>

        <button type="submit" class="btn-auth">
            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
        </button>
    </form>

    <div class="demo-info mt-4">
        <div class="demo-title"><i class="bi bi-info-circle"></i> Demo Credentials</div>
        <div class="demo-credential">
            <span class="role">Admin:</span>
            <span>admin@restaurant.com / password</span>
        </div>
        <div class="demo-credential">
            <span class="role">Manager:</span>
            <span>manager@restaurant.com / password</span>
        </div>
        <div class="demo-credential">
            <span class="role">Staff:</span>
            <span>staff@restaurant.com / password</span>
        </div>
    </div>
</div>

<div class="auth-footer">
    Don't have an account? <a href="<?php echo e(route('register')); ?>">Create one</a>
</div>

<script>
function togglePass() {
    const input = document.getElementById('passwordInput');
    const icon = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\TAIBA\Downloads\restaurant-management-system\restaurant-ms\resources\views/auth/login.blade.php ENDPATH**/ ?>