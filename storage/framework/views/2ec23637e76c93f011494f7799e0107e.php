<?php $__env->startSection('title', 'KERANJANG | POSER PATROL'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $total = collect($cart)->sum(fn ($i) => $i['price'] * $i['quantity']);
    $free  = (int) config('shipping.free_shipping_min');
?>
<div class="px-4 md:px-6 pt-10 max-w-6xl">
    <h1 class="text-2xl md:text-4xl font-black tracking-tighter uppercase mb-10">Keranjang</h1>

    <?php if(count($cart) > 0): ?>
        <div class="md:flex gap-12">
            <div class="flex-1 min-w-0">
                <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $src = $item['image'] ?? null;
                        if ($src && !\Illuminate\Support\Str::startsWith($src, ['http', '/'])) { $src = asset('storage/' . $src); }
                        $pid = $item['product_id'] ?? null;
                    ?>
                    <div class="flex gap-4 py-6 border-t border-[#ececec]">
                        <a href="<?php echo e($pid ? route('products.show', $pid) : '#'); ?>" class="w-24 h-24 bg-[#f4f4f4] shrink-0 overflow-hidden block">
                            <?php if($src): ?><img src="<?php echo e($src); ?>" alt="" class="w-full h-full object-cover"><?php endif; ?>
                        </a>
                        <div class="flex-1 min-w-0">
                            <a href="<?php echo e($pid ? route('products.show', $pid) : '#'); ?>" class="font-bold hover:opacity-60 block"><?php echo e($item['name']); ?></a>
                            <?php if(!empty($item['part'])): ?><span class="inline-block mt-1 text-[10px] font-bold uppercase bg-black text-white px-2 py-0.5 rounded-full"><?php echo e($item['part']); ?></span><?php endif; ?>
                            <?php if(!empty($item['size'])): ?><p class="text-xs text-[#6b6b6b] mt-1">Ukuran: <b class="text-black"><?php echo e($item['size']); ?></b></p><?php endif; ?>
                            <p class="text-xs text-[#6b6b6b] mt-1">Rp <?php echo e(number_format($item['price'], 0, ',', '.')); ?></p>

                            <div class="flex items-center gap-4 mt-3">
                                <form action="<?php echo e(route('cart.update')); ?>" method="POST" class="flex items-center gap-1">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="key" value="<?php echo e($key); ?>">
                                    <input type="number" name="quantity" value="<?php echo e($item['quantity']); ?>" min="1" class="field !w-16 !py-2 text-center">
                                    <button type="submit" class="text-xs px-2 hover:opacity-50 u-link">Update</button>
                                </form>
                                <form action="<?php echo e(route('cart.remove')); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="key" value="<?php echo e($key); ?>">
                                    <button type="submit" class="text-xs u-link text-[#9a9a9a] hover:text-black">Hapus</button>
                                </form>
                            </div>
                        </div>
                        <div class="font-bold text-right shrink-0">Rp <?php echo e(number_format($item['price'] * $item['quantity'], 0, ',', '.')); ?></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <div class="border-t border-[#ececec] pt-6"><a href="<?php echo e(route('products.index')); ?>" class="text-xs hover:opacity-50">&larr; Lanjut belanja</a></div>
            </div>

            <aside class="md:w-80 mt-10 md:mt-0 h-fit md:sticky md:top-40">
                <div class="border border-[#e6e6e6] p-6">
                    <h2 class="font-bold uppercase text-xs tracking-wide mb-5">Ringkasan</h2>
                    <div class="flex justify-between mb-2"><span>Subtotal</span><span class="font-bold">Rp <?php echo e(number_format($total, 0, ',', '.')); ?></span></div>
                    <div class="flex justify-between text-[#6b6b6b] text-xs mb-5"><span>Ongkir</span><span>Dihitung di checkout</span></div>
                    <?php if($free > 0): ?>
                        <?php $left = max(0, $free - $total); ?>
                        <div class="mb-5 text-xs">
                            <?php if($left > 0): ?>
                                <p class="mb-2 text-[#6b6b6b]">Belanja <b class="text-black">Rp <?php echo e(number_format($left, 0, ',', '.')); ?></b> lagi untuk gratis ongkir Reguler.</p>
                            <?php else: ?>
                                <p class="mb-2 text-emerald-600 font-bold">Anda mendapat gratis ongkir Reguler!</p>
                            <?php endif; ?>
                            <div class="h-1 bg-[#ececec]"><div class="h-1 bg-black" style="width: <?php echo e(min(100, round($total / $free * 100))); ?>%"></div></div>
                        </div>
                    <?php endif; ?>
                    <a href="<?php echo e(route('checkout')); ?>" class="btn">Checkout</a>
                </div>
            </aside>
        </div>
    <?php else: ?>
        <div class="py-20 text-center">
            <p class="font-bold mb-2">Keranjang Anda kosong</p>
            <p class="text-xs text-[#9a9a9a] mb-6">Temukan deck, sepatu, dan perlengkapan favorit Anda.</p>
            <a href="<?php echo e(route('products.index')); ?>" class="btn !w-auto inline-block px-10 !py-3 !text-xs">Mulai belanja</a>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\poser\resources\views/cart/index.blade.php ENDPATH**/ ?>