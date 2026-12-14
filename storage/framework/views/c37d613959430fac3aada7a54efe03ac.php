<?php $__env->startSection('title', 'LOGIN | POSER PATROL'); ?>

<?php $__env->startSection('content'); ?>
<div class="grid md:grid-cols-2 min-h-[calc(100vh-3.5rem)]">
    <div class="relative hidden md:block bg-black">
        <img src="<?php echo e(\App\Support\SiteImage::url('auth', 1400)); ?>" alt="" class="absolute inset-0 w-full h-full object-cover opacity-90">
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
        <p class="absolute bottom-10 left-10 text-white text-5xl font-black tracking-tighter leading-[0.95]">Poser Patrol<br>Skateshop</p>
    </div>
    <div class="flex items-center justify-center px-6 py-16">
        <div class="w-full max-w-sm">

    <h1 class="text-xl font-black tracking-tighter mb-8">Login</h1>

    <form action="<?php echo e(route('login')); ?>" method="POST" class="space-y-5">
        <?php echo csrf_field(); ?>
        <div>
            <label class="label">Email</label>
            <input type="email" name="email" value="<?php echo e(old('email')); ?>" required class="field">
            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="err"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div>
            <label class="label">Password</label>
            <input type="password" name="password" required class="field">
            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="err"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            <a href="<?php echo e(route('password.request')); ?>" class="text-xs text-[#9a9a9a] u-link mt-2 inline-block">Lupa password?</a>
        </div>
        <button type="submit" class="btn">Login</button>
    </form>

    <p class="mt-8 text-xs text-[#9a9a9a]">Belum punya akun? <a href="<?php echo e(route('register')); ?>" class="text-black u-link">Register</a></p>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\poser\resources\views/auth/login.blade.php ENDPATH**/ ?>