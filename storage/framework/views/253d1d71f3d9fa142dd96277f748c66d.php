<?php $__env->startSection('title', 'BRANDS | POSER PATROL'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-[#f5f5f5] pb-20">
<div class="px-4 md:px-6 pt-10">
    <h1 class="sec-title text-2xl md:text-4xl font-black tracking-tighter uppercase mb-4">Shop by Brand</h1>
    <p class="text-xs text-[#6b6b6b] mb-10"><?php echo e($brands->count()); ?> brand &middot; brand dengan label "segera hadir" belum memiliki produk.</p>

    <?php $grouped = $brands->groupBy(fn ($b) => ctype_alpha(substr($b['name'], 0, 1)) ? strtoupper(substr($b['name'], 0, 1)) : '#'); ?>
    <div class="space-y-12">
        <?php $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $letter => $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <section>
                <h2 class="text-3xl font-black tracking-tighter text-[#cfcfcf] mb-4"><?php echo e($letter); ?></h2>
                <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 xl:grid-cols-8 gap-3 md:gap-4">
                    <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $len = mb_strlen($b['name']); ?>
                        <a href="<?php echo e(route('products.index', ['brand' => [$b['name']]])); ?>" class="group block text-center">
                            <div class="aspect-square bg-white border border-[#e6e6e6] flex items-center justify-center p-3 transition duration-300 group-hover:border-black group-hover:shadow-lg group-hover:-translate-y-0.5 <?php echo e($b['count'] === 0 ? 'opacity-75' : ''); ?>">
                                <?php if($b['logo']): ?>
                                    <img src="<?php echo e($b['logo']); ?>" alt="<?php echo e($b['name']); ?>" loading="lazy" class="max-h-full max-w-full object-contain p-2">
                                <?php else: ?>
                                    <span class="font-black uppercase tracking-tight leading-tight text-center break-words <?php echo e($len > 14 ? 'text-[11px]' : ($len > 8 ? 'text-sm' : 'text-lg')); ?>"><?php echo e($b['name']); ?></span>
                                <?php endif; ?>
                            </div>
                            <?php if($b['logo']): ?><span class="block mt-2 text-xs font-bold leading-tight"><?php echo e($b['name']); ?></span><?php endif; ?>
                            <span class="block mt-1 text-[10px] text-[#9a9a9a]"><?php echo e($b['count'] > 0 ? $b['count'] . ' produk' : 'segera hadir'); ?></span>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\poser\resources\views/products/brands.blade.php ENDPATH**/ ?>