<?php $__env->startSection('content'); ?>
<?php
    $pendingVerif = \App\Models\Order::where('status', 'pending')->whereNotNull('payment_proof')->count();
    $adminNav = [
        ['admin.dashboard', 'Dashboard', 0],
        ['admin.orders',    'Orders',    $pendingVerif],
        ['admin.products',  'Products',  0],
        ['admin.reports',   'Reports',   0],
    ];
?>
<div class="md:flex normal-case font-medium text-[13px] leading-normal">
    <aside class="md:w-60 shrink-0 md:min-h-[calc(100vh-3.5rem)] border-b md:border-b-0 md:border-r border-[#ececec] px-4 md:px-8 py-5 md:py-10">
        <p class="hidden md:block text-[11px] uppercase font-bold text-[#9a9a9a] mb-5">Admin</p>
        <nav class="flex md:flex-col gap-x-6 gap-y-3 overflow-x-auto whitespace-nowrap">
            <?php $__currentLoopData = $adminNav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$route, $label, $badge]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route($route)); ?>" class="flex items-center justify-between transition <?php echo e(request()->routeIs($route) ? 'text-black font-bold' : 'text-[#8a8a8a] hover:text-black'); ?>">
                    <span><?php echo e($label); ?></span>
                    <?php if($badge > 0): ?>
                        <span class="ml-2 text-[10px] bg-black text-white px-1.5 py-0.5"><?php echo e($badge); ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('products.create')); ?>" class="md:mt-6 underline underline-offset-4 hover:opacity-60">+ Add product</a>
            <a href="<?php echo e(route('products.index')); ?>" class="text-[#8a8a8a] hover:text-black">View store &nearr;</a>
        </nav>
    </aside>

    <div class="flex-1 min-w-0 px-4 md:px-10 py-8 md:py-10">
        <?php echo $__env->yieldContent('admin'); ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\poser\resources\views/layouts/admin.blade.php ENDPATH**/ ?>