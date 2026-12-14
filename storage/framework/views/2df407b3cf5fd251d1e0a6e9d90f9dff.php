<?php $__env->startSection('title', $order->order_number . ' | POSER PATROL'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $type  = $order->payment_type;
    $rp    = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $steps = ['Pembayaran', 'Diproses', 'Dikirim', 'Selesai'];
    $idx   = ['pending' => 0, 'diproses' => 1, 'dikirim' => 2, 'selesai' => 3][$order->status] ?? -1;
    if ($order->status === 'pending' && $order->payment_proof) { $steps[0] = 'Verifikasi'; }
?>
<div class="px-4 md:px-6 pt-6 max-w-6xl">
    <a href="<?php echo e(route('orders.index')); ?>" class="text-xs hover:opacity-50">&larr; Semua pesanan</a>

    <div class="mt-8 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-xl md:text-3xl font-black tracking-tighter"><?php echo e($order->order_number); ?></h1>
            <p class="text-xs text-[#9a9a9a] mt-1"><?php echo e($order->created_at->format('d M Y, H:i')); ?></p>
        </div>
        <?php echo $__env->make('partials.status', ['status' => $order->status, 'proof' => $order->payment_proof], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>

    
    <?php if($order->status !== 'dibatalkan'): ?>
        <div class="mt-10 flex items-center">
            <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center <?php echo e($i < count($steps) - 1 ? 'flex-1' : ''); ?>">
                    <div class="flex flex-col items-center gap-2">
                        <span class="w-7 h-7 flex items-center justify-center text-[11px] <?php echo e($i <= $idx ? 'bg-black text-white' : 'border border-[#d0d0d0] text-[#b0b0b0]'); ?>"><?php echo e($i + 1); ?></span>
                        <span class="text-[10px] <?php echo e($i <= $idx ? '' : 'text-[#b0b0b0]'); ?>"><?php echo e($label); ?></span>
                    </div>
                    <?php if($i < count($steps) - 1): ?>
                        <div class="flex-1 h-px mx-2 -mt-5 <?php echo e($i < $idx ? 'bg-black' : 'bg-[#e0e0e0]'); ?>"></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php else: ?>
        <div class="mt-10 bg-neutral-100 p-5 text-xs normal-case font-medium">Pesanan ini dibatalkan. Stok produk telah dikembalikan.</div>
    <?php endif; ?>

    <div class="mt-12 grid md:grid-cols-5 gap-12">
        
        <div class="md:col-span-3 space-y-8">
        <?php if($order->status === 'pending'): ?>
            <section>
                <h2 class="text-xs text-[#9a9a9a] mb-5">Pembayaran &mdash; <?php echo e($order->payment_label); ?></h2>

                <?php if($type === 'qris'): ?>
                    <div class="border border-[#e0e0e0] p-6 md:p-8 flex flex-col sm:flex-row gap-8 items-center">
                        <div class="bg-white p-3 border border-[#ececec] shrink-0">
                            <img src="<?php echo e($qrisUrl); ?>" alt="QRIS" class="w-56 h-auto">
                        </div>
                        <div class="normal-case font-medium text-sm space-y-3 text-center sm:text-left">
                            <p class="uppercase font-bold">Scan untuk membayar</p>
                            <p class="text-[#6b6b6b]">Buka e-wallet atau mobile banking, pilih <b>Scan QRIS</b>, lalu arahkan ke kode di samping.</p>
                            <p class="text-[#6b6b6b]">Merchant: <b class="text-black"><?php echo e(config('payment.merchant')); ?></b></p>
                            <p class="text-2xl font-black tracking-tighter text-black uppercase"><?php echo e($rp($order->grand_total)); ?></p>
                            <p class="text-xs text-[#9a9a9a]">Pastikan nominal sesuai, lalu unggah bukti pembayaran di bawah.</p>
                            <?php if($qrisIsDemo && config('app.debug')): ?>
                                <p class="text-xs text-red-600">Mode demo: QRIS toko belum dipasang (public/images/payment/qris.png).</p>
                            <?php endif; ?>
                        </div>
                    </div>

                <?php elseif($type === 'transfer'): ?>
                    <div class="space-y-2">
                        <?php $__currentLoopData = config('payment.banks'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="border border-[#e0e0e0] p-5 flex flex-wrap items-center justify-between gap-4">
                                <div>
                                    <p class="text-xs text-[#9a9a9a]"><?php echo e($b['bank']); ?></p>
                                    <p class="text-xl md:text-2xl font-black tracking-tight tabular-nums"><?php echo e($b['number']); ?></p>
                                    <p class="text-xs normal-case font-medium text-[#6b6b6b]">a.n. <?php echo e($b['name']); ?></p>
                                </div>
                                <button type="button" data-copy="<?php echo e($b['number']); ?>" class="text-xs underline underline-offset-4 hover:opacity-50">Salin</button>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <div class="bg-[#f7f7f7] p-5 flex flex-wrap items-center justify-between gap-4">
                            <div><p class="text-xs text-[#9a9a9a]">Jumlah transfer</p><p class="text-xl font-black tracking-tighter"><?php echo e($rp($order->grand_total)); ?></p></div>
                            <button type="button" data-copy="<?php echo e((int) $order->grand_total); ?>" class="text-xs underline underline-offset-4 hover:opacity-50">Salin nominal</button>
                        </div>
                    </div>

                <?php else: ?>
                    <div class="border border-[#e0e0e0] p-6 normal-case font-medium text-sm text-[#6b6b6b]">
                        Pesanan dibayar tunai saat barang diterima. Admin akan menghubungi Anda untuk konfirmasi pengiriman.
                    </div>
                <?php endif; ?>
            </section>

            <?php if($type !== 'cod'): ?>
                <section>
                    <h2 class="text-xs text-[#9a9a9a] mb-5">Bukti pembayaran</h2>

                    <?php if($order->payment_proof): ?>
                        <div class="flex gap-5 items-start mb-6">
                            <a href="#" data-zoom="<?php echo e($order->proof_url); ?>" class="block w-28 h-28 bg-[#f2f2f2] overflow-hidden border border-[#ececec] hover:border-black transition shrink-0">
                                <img src="<?php echo e($order->proof_url); ?>" alt="Bukti pembayaran" class="w-full h-full object-cover pointer-events-none">
                            </a>
                            <p class="text-xs normal-case font-medium text-[#6b6b6b]">Bukti diterima <?php echo e(optional($order->proof_uploaded_at)->format('d M Y, H:i')); ?>.<br>Admin sedang memverifikasi pembayaran Anda. Anda dapat mengganti foto bila salah.</p>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('orders.proof', $order->id)); ?>" method="POST" enctype="multipart/form-data" class="space-y-4 max-w-md">
                        <?php echo csrf_field(); ?>
                        <input type="file" name="payment_proof" accept="image/*" data-preview="#proofPreview" required class="field">
                        <img id="proofPreview" src="" alt="Pratinjau" class="hidden max-h-64 border border-[#ececec]">
                        <?php $__errorArgs = ['payment_proof'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="err"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <button type="submit" class="btn"><?php echo e($order->payment_proof ? 'Ganti bukti pembayaran' : 'Kirim bukti pembayaran'); ?></button>
                    </form>
                </section>
            <?php endif; ?>
        <?php elseif($order->status !== 'dibatalkan'): ?>
            <section class="border border-[#e0e0e0] p-6 normal-case font-medium text-sm space-y-2">
                <p class="uppercase font-bold"><?php echo e($order->status === 'selesai' ? 'Pesanan selesai' : 'Pembayaran diterima'); ?></p>
                <p class="text-[#6b6b6b]">
                    <?php if($order->status === 'diproses'): ?> Pesanan Anda sedang disiapkan. <?php elseif($order->status === 'dikirim'): ?> Pesanan sedang dalam pengiriman. <?php else: ?> Terima kasih telah berbelanja di Poser Patrol. <?php endif; ?>
                </p>
                <?php if($order->tracking_number): ?><p class="text-[#6b6b6b]">No. resi: <b class="text-black"><?php echo e($order->tracking_number); ?></b></p><?php endif; ?>
                <?php if($order->payment_proof): ?>
                    <a href="#" data-zoom="<?php echo e($order->proof_url); ?>" class="text-xs underline underline-offset-4">Lihat bukti pembayaran</a>
                <?php endif; ?>
            </section>
        <?php endif; ?>
        </div>

        
        <aside class="md:col-span-2 space-y-8">
            <section>
                <h2 class="text-xs text-[#9a9a9a] mb-5">Item</h2>
                <div class="space-y-4">
                    <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex gap-4 text-xs">
                            <div class="w-16 h-16 bg-[#f2f2f2] shrink-0 overflow-hidden"><?php if($item->product && $item->product->image_url): ?><img src="<?php echo e($item->product->image_url); ?>" alt="" class="w-full h-full object-cover"><?php endif; ?></div>
                            <div class="flex-1 min-w-0"><span class="block truncate"><?php echo e($item->product->name ?? 'Produk dihapus'); ?></span><span class="text-[#9a9a9a]"><?php if($item->size): ?>Ukuran <?php echo e($item->size); ?> &middot; <?php endif; ?><?php echo e($item->quantity); ?> x <?php echo e($rp($item->price)); ?></span></div>
                            <span class="shrink-0"><?php echo e($rp($item->price * $item->quantity)); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="mt-6 pt-4 border-t border-[#e6e6e6] space-y-2">
                    <div class="flex justify-between text-xs"><span>Subtotal</span><span><?php echo e($rp($order->total_amount)); ?></span></div>
                    <div class="flex justify-between text-xs"><span>Ongkir (<?php echo e($order->courier_label); ?>)</span><span><?php echo e($order->shipping_cost > 0 ? $rp($order->shipping_cost) : 'GRATIS'); ?></span></div>
                    <div class="flex justify-between pt-3 border-t border-black font-black"><span>Total</span><span><?php echo e($rp($order->grand_total)); ?></span></div>
                </div>
            </section>
            <section class="text-xs normal-case font-medium text-[#6b6b6b]">
                <h2 class="text-xs text-[#9a9a9a] mb-3 uppercase font-bold">Pengiriman</h2>
                <p class="text-black font-bold"><?php echo e($order->shipping_name); ?></p>
                <p><?php echo e($order->shipping_phone); ?></p>
                <p class="mt-1"><?php echo e($order->shipping_address); ?></p>
                <?php if($order->destination_region): ?>
                    <p class="mt-1 text-black font-bold"><?php echo e($order->destination_region); ?> <?php echo e($order->shipping_postal_code); ?></p>
                <?php elseif($order->city_info): ?>
                    <p class="mt-1 text-black font-bold"><?php echo e($order->city_info['name']); ?>, <?php echo e($order->city_info['province']); ?></p>
                <?php endif; ?>
                <?php if($order->has_coordinates): ?>
                    <p class="mt-2">
                        <a href="<?php echo e($order->map_url); ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-[11px] font-bold text-black u-link hover:opacity-60">
                            &#128205; Lihat titik lokasi di Peta (<?php echo e(number_format($order->shipping_lat, 5)); ?>, <?php echo e(number_format($order->shipping_lng, 5)); ?>)
                        </a>
                    </p>
                <?php endif; ?>
            </section>
            <?php if($order->status === 'pending'): ?>
                <form action="<?php echo e(route('orders.cancel', $order->id)); ?>" method="POST" onsubmit="return confirm('Batalkan pesanan ini?')">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="text-xs u-link text-[#9a9a9a] hover:text-black normal-case">Batalkan pesanan</button>
                </form>
            <?php endif; ?>
        </aside>
    </div>

    
    <?php if($order->status !== 'dibatalkan'): ?>
        <section class="mt-16 pt-10 border-t border-black">
            <?php echo $__env->make('orders._tracking', ['order' => $order], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </section>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\poser\resources\views/orders/show.blade.php ENDPATH**/ ?>