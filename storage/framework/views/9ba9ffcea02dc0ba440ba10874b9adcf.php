<?php $__env->startSection('title', 'LACAK PESANAN | POSER PATROL'); ?>

<?php $__env->startSection('content'); ?>
<div class="px-4 md:px-6 pt-10 max-w-5xl">
    <h1 class="sec-title text-2xl md:text-4xl font-black tracking-tighter uppercase mb-4">Lacak Pesanan</h1>
    <p class="text-xs text-[#9a9a9a] mb-8 normal-case">Masukkan nomor pesanan dan nomor HP penerima untuk melihat status dan posisi paket.</p>

    <form method="POST" action="<?php echo e(route('track')); ?>" class="grid sm:grid-cols-3 gap-3 max-w-3xl mb-12">
        <?php echo csrf_field(); ?>
        <input type="text" name="order_number" value="<?php echo e(request('order_number')); ?>" placeholder="No. pesanan (POSER-XXXXXXXX)" required class="field">
        <input type="text" name="phone" value="<?php echo e(request('phone')); ?>" placeholder="No. HP penerima" required class="field">
        <button type="submit" class="btn">Lacak</button>
    </form>

    <?php if($notFound): ?>
        <div class="bg-black text-white p-5 text-xs normal-case max-w-3xl">Pesanan tidak ditemukan. Periksa kembali nomor pesanan dan nomor HP penerima.</div>
    <?php endif; ?>

    <?php if($order): ?>
        <div class="border-t border-black pt-8">
            <div class="flex flex-wrap items-start justify-between gap-4 mb-10">
                <div>
                    <h2 class="text-xl md:text-2xl font-black tracking-tighter"><?php echo e($order->order_number); ?></h2>
                    <p class="text-xs text-[#9a9a9a] normal-case mt-1"><?php echo e($order->created_at->format('d M Y, H:i')); ?> &middot; ke <?php echo e($order->city_info['name'] ?? '-'); ?></p>
                </div>
                <?php echo $__env->make('partials.status', ['status' => $order->status, 'proof' => $order->payment_proof], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
            <?php echo $__env->make('orders._tracking', ['order' => $order], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\poser\resources\views/support/track.blade.php ENDPATH**/ ?>