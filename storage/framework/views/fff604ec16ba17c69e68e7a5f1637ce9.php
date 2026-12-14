<?php
    $max = max(1, collect($series)->max('value'));
    $n = count($series);
    $hasData = collect($series)->sum('value') > 0;
?>
<div class="relative">
    <div class="flex items-end gap-[3px] h-52 border-b border-[#ececec]">
        <?php $__currentLoopData = $series; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="group relative flex-1 h-full flex items-end">
                <div class="w-full bg-black group-hover:bg-[#6b6b6b] transition-colors" style="height: <?php echo e($p['value'] > 0 ? max(2, round($p['value'] / $max * 100)) : 0); ?>%"></div>
                <div class="hidden group-hover:block absolute bottom-full mb-2 left-1/2 -translate-x-1/2 bg-black text-white text-[10px] px-2 py-1 whitespace-nowrap z-10"><?php echo e($p['label']); ?> &middot; Rp <?php echo e(number_format($p['value'], 0, ',', '.')); ?></div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php if (! ($hasData)): ?>
        <div class="absolute inset-0 flex items-center justify-center text-[#9a9a9a] text-xs pb-6">Belum ada penjualan pada periode ini</div>
    <?php endif; ?>
    <div class="flex justify-between text-[10px] text-[#9a9a9a] mt-2">
        <span><?php echo e($series[0]['label'] ?? ''); ?></span>
        <span><?php echo e($series[(int) (($n - 1) / 2)]['label'] ?? ''); ?></span>
        <span><?php echo e($series[$n - 1]['label'] ?? ''); ?></span>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\poser\resources\views/admin/_chart.blade.php ENDPATH**/ ?>