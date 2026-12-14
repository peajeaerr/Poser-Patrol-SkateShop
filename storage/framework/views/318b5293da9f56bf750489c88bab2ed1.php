<?php $v = max(0, min(5, (float) ($value ?? 0))); ?>
<span class="stars text-[13px]" title="<?php echo e(number_format($v, 1)); ?> dari 5">&#9733;&#9733;&#9733;&#9733;&#9733;<span style="width: <?php echo e($v / 5 * 100); ?>%">&#9733;&#9733;&#9733;&#9733;&#9733;</span></span>
<?php /**PATH C:\xampp\htdocs\poser\resources\views/partials/stars.blade.php ENDPATH**/ ?>