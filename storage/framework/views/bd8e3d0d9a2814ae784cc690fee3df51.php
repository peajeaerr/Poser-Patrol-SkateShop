<?php $__env->startSection('title', strtoupper($shop['name']) . ' SHOP | POSER PATROL'); ?>

<?php $__env->startSection('content'); ?>
<div class="px-4 md:px-6 pt-6">
    <a href="<?php echo e(route('products.index')); ?>" class="text-xs hover:opacity-50">&larr; Back</a>

    <div class="mt-10 md:mt-16 md:flex md:gap-24">
        <div class="md:w-1/3 md:sticky md:top-24 md:self-start">
            <h1 class="text-xl md:text-2xl font-black tracking-tighter mb-8"><?php echo e($shop['name']); ?></h1>

            <p class="mb-6">
                <?php $__currentLoopData = $shop['address']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo e($line); ?><br><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </p>
            <p class="mb-6"><?php echo e($shop['phone']); ?></p>
            <p class="mb-6">
                <?php $__currentLoopData = $shop['hours']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo e($line); ?><br><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </p>
            <a class="u-link hover:opacity-50" target="_blank" rel="noopener"
               href="https://www.google.com/maps/search/?api=1&query=<?php echo e(urlencode(implode(' ', $shop['address']))); ?>">Map</a>
        </div>

        <div class="mt-12 md:mt-0 md:w-2/3 space-y-1">
            <?php $__empty_1 = true; $__currentLoopData = $shop['images']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <img src="<?php echo e(\Illuminate\Support\Str::startsWith($img, 'http') ? $img : asset($img)); ?>" alt="<?php echo e($shop['name']); ?>" class="w-full block" loading="lazy">
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php $__currentLoopData = ['shop', 'hero', 'apparel']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <img src="<?php echo e(\App\Support\SiteImage::url($k, 1400)); ?>" alt="<?php echo e($shop['name']); ?>" class="w-full block" loading="lazy">
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\poser\resources\views/shops/show.blade.php ENDPATH**/ ?>