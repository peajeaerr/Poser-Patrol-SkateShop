<?php $__env->startSection('content'); ?>
<?php
    $me = auth()->user();
    $accountNav = [
        ['account.profile',   'Profil Saya',  'M20 21a8 8 0 1 0-16 0M12 13a5 5 0 1 0 0-10 5 5 0 0 0 0 10z'],
        ['account.addresses', 'Alamat',       'M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11zM12 12a2 2 0 1 0 0-.01'],
        ['orders.index',      'Pesanan Saya', 'M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4zM3 6h18M16 10a4 4 0 0 1-8 0'],
        ['wishlist.index',    'Wishlist',     'M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z'],
        ['account.password',  'Ubah Password', 'M5 11h14v10H5zM8 11V7a4 4 0 0 1 8 0v4'],
    ];
?>
<div class="bg-[#f5f5f5] pb-20 min-h-[70vh]">
    <div class="px-4 md:px-6 pt-8 lg:flex gap-8 max-w-[1400px]">
        <aside class="lg:w-72 shrink-0 mb-6 lg:mb-0">
            <div class="bg-white border border-[#ececec] rounded-2xl p-5 lg:sticky lg:top-40">
                <div class="flex items-center gap-3 pb-5 mb-4 border-b border-[#f0f0f0]">
                    <div class="w-12 h-12 rounded-full bg-black text-white flex items-center justify-center font-black text-lg overflow-hidden shrink-0">
                        <?php if($me->avatar_url): ?><img src="<?php echo e($me->avatar_url); ?>" alt="" class="w-full h-full object-cover"><?php else: ?><?php echo e($me->initial); ?><?php endif; ?>
                    </div>
                    <div class="min-w-0">
                        <p class="font-bold truncate"><?php echo e($me->name); ?></p>
                        <p class="text-[11px] text-[#9a9a9a] truncate"><?php echo e($me->email); ?></p>
                    </div>
                </div>
                <nav class="flex lg:flex-col gap-1 overflow-x-auto hide-scrollbar text-sm">
                    <?php $__currentLoopData = $accountNav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$route, $label, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route($route)); ?>" class="shrink-0 flex items-center gap-3 px-3 py-2.5 rounded-xl transition whitespace-nowrap <?php echo e(request()->routeIs($route) ? 'bg-black text-white font-bold' : 'text-[#555] hover:bg-[#f2f2f2]'); ?>">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="<?php echo e($icon); ?>"/></svg><?php echo e($label); ?>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </nav>
            </div>
        </aside>

        <div class="flex-1 min-w-0">
            <?php echo $__env->yieldContent('account'); ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\poser\resources\views/layouts/account.blade.php ENDPATH**/ ?>