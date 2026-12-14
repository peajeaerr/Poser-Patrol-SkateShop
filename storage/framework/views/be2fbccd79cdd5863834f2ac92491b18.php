<?php $__env->startSection('title', 'ORDERS | POSER PATROL'); ?>

<?php $__env->startSection('content'); ?>
<div class="px-4 md:px-6 pt-10 max-w-4xl">
    <h1 class="text-xl md:text-3xl font-black tracking-tighter mb-10">Orders</h1>

    <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <a href="<?php echo e(route('orders.show', $order->id)); ?>" class="block border-t border-black py-6 group">
            <div class="flex flex-wrap justify-between items-start gap-3 mb-5">
                <div>
                    <span class="block group-hover:opacity-50 transition"><?php echo e($order->order_number); ?></span>
                    <span class="text-xs text-[#9a9a9a]"><?php echo e($order->created_at->format('d M Y, H:i')); ?> &middot; <?php echo e($order->payment_label); ?></span>
                </div>
                <?php echo $__env->make('partials.status', ['status' => $order->status, 'proof' => $order->payment_proof], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>

            <div class="flex items-center justify-between gap-6">
                <div class="flex -space-x-2">
                    <?php $__currentLoopData = $order->items->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="w-14 h-14 bg-[#f2f2f2] border-2 border-white overflow-hidden">
                            <?php if($item->product && $item->product->image_url): ?><img src="<?php echo e($item->product->image_url); ?>" alt="" class="w-full h-full object-cover"><?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if($order->items->count() > 4): ?>
                        <div class="w-14 h-14 bg-[#f2f2f2] border-2 border-white flex items-center justify-center text-xs">+<?php echo e($order->items->count() - 4); ?></div>
                    <?php endif; ?>
                </div>
                <div class="text-right">
                    <span class="block">Rp <?php echo e(number_format($order->grand_total, 0, ',', '.')); ?></span>
                    <span class="text-xs underline underline-offset-4">
                        <?php echo e($order->status === 'pending' && !$order->payment_proof && $order->payment_type !== 'cod' ? 'Bayar sekarang' : 'Lihat detail'); ?> &rarr;
                    </span>
                </div>
            </div>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-[#9a9a9a] text-xs mb-8">Belum ada pesanan.</p>
        <a href="<?php echo e(route('products.index')); ?>" class="btn !w-auto inline-block px-10">Web Shop</a>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\poser\resources\views/orders/index.blade.php ENDPATH**/ ?>