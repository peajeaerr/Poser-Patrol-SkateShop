<?php $__env->startSection('title', 'LUPA PASSWORD | POSER PATROL'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex items-center justify-center px-6 py-16 min-h-[calc(100vh-3.5rem)]">
    <div class="w-full max-w-sm">
        <h1 class="text-xl font-black tracking-tighter mb-8">Lupa Password</h1>
        <p class="text-sm text-[#9a9a9a] mb-6">Masukkan email akunmu, kami kirim link untuk membuat password baru.</p>
        <form action="<?php echo e(route('password.email')); ?>" method="POST" class="space-y-5">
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
            <button type="submit" class="btn">Kirim Link Reset</button>
        </form>
        <p class="mt-8 text-xs text-[#9a9a9a]"><a href="<?php echo e(route('login')); ?>" class="text-black u-link">Kembali ke Login</a></p>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\poser\resources\views/auth/forgot-password.blade.php ENDPATH**/ ?>