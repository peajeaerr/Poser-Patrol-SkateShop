<?php $__env->startSection('title', 'ORDERS | ADMIN'); ?>

<?php $__env->startSection('admin'); ?>
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div>
        <p class="text-[11px] uppercase font-bold text-[#9a9a9a] mb-1">Kelola</p>
        <h1 class="text-2xl md:text-3xl font-black tracking-tighter">Orders</h1>
    </div>
    <form method="GET" class="flex gap-2">
        <?php if($status !== 'all'): ?><input type="hidden" name="status" value="<?php echo e($status); ?>"><?php endif; ?>
        <input type="text" name="q" value="<?php echo e($search); ?>" placeholder="Cari no. order / nama" class="field !py-2 w-56">
        <button class="btn !w-auto !py-2 px-5 !text-xs">Cari</button>
    </form>
</div>


<?php
    $tabs = ['all' => 'Semua', 'verifikasi' => 'Perlu verifikasi', 'menunggu' => 'Belum bayar', 'diproses' => 'Diproses', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'];
?>
<div class="flex gap-6 overflow-x-auto whitespace-nowrap border-b border-[#ececec] mb-6 text-[13px]">
    <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('admin.orders', array_filter(['status' => $key === 'all' ? null : $key, 'q' => $search]))); ?>"
           class="pb-3 -mb-px border-b-2 transition <?php echo e($status === $key ? 'border-black font-bold' : 'border-transparent text-[#8a8a8a] hover:text-black'); ?>">
            <?php echo e($label); ?> <span class="text-[11px] text-[#9a9a9a]"><?php echo e($counts[$key]); ?></span>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="space-y-3">
<?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="card">
        <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 border-b border-[#f0f0f0]">
            <div>
                <span class="font-bold"><?php echo e($order->order_number); ?></span>
                <span class="text-[11px] text-[#9a9a9a] ml-2"><?php echo e($order->created_at->format('d M Y, H:i')); ?></span>
            </div>
            <?php echo $__env->make('partials.status', ['status' => $order->status, 'proof' => $order->payment_proof], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>

        <div class="grid md:grid-cols-12 gap-6 p-5">
            
            <div class="md:col-span-3">
                <p class="text-[11px] text-[#9a9a9a] mb-1">Pelanggan</p>
                <p class="font-bold"><?php echo e($order->shipping_name); ?></p>
                <p class="text-[#6b6b6b]"><?php echo e($order->shipping_phone); ?></p>
                <p class="text-[#6b6b6b] mt-1 text-xs"><?php echo e($order->shipping_address); ?></p>
                <?php if($order->destination_region): ?>
                    <p class="mt-2 text-xs"><b><?php echo e($order->destination_region); ?></b> <?php echo e($order->shipping_postal_code); ?><br>
                        <span class="text-[#6b6b6b]"><?php echo e($order->courier_label); ?> &middot; ongkir <?php echo e($order->shipping_cost > 0 ? 'Rp ' . number_format($order->shipping_cost, 0, ',', '.') : 'gratis'); ?></span></p>
                <?php elseif($order->city_info): ?>
                    <p class="mt-2 text-xs"><b><?php echo e($order->city_info['name']); ?></b>, <?php echo e($order->city_info['province']); ?><br>
                        <span class="text-[#6b6b6b]"><?php echo e($order->courier_label); ?> &middot; ongkir <?php echo e($order->shipping_cost > 0 ? 'Rp ' . number_format($order->shipping_cost, 0, ',', '.') : 'gratis'); ?></span></p>
                <?php endif; ?>
                <?php if($order->has_coordinates): ?>
                    <a href="<?php echo e($order->map_url); ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-1 mt-2 text-[11px] font-bold bg-[#f3f3f3] hover:bg-black hover:text-white px-2.5 py-1 rounded-lg transition">
                        &#128205; Buka Peta (<?php echo e(number_format($order->shipping_lat, 5)); ?>, <?php echo e(number_format($order->shipping_lng, 5)); ?>)
                    </a>
                <?php endif; ?>
            </div>

            
            <div class="md:col-span-3">
                <p class="text-[11px] text-[#9a9a9a] mb-1">Item</p>
                <ul class="space-y-1">
                    <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="flex justify-between gap-3 text-xs"><span class="truncate"><?php echo e($item->product->name ?? 'Produk dihapus'); ?><?php if($item->size): ?> <span class="text-[#6b6b6b]">(<?php echo e($item->size); ?>)</span><?php endif; ?> <span class="text-[#9a9a9a]">x<?php echo e($item->quantity); ?></span></span></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <p class="mt-3 text-[11px] text-[#9a9a9a]">Subtotal Rp <?php echo e(number_format($order->total_amount, 0, ',', '.')); ?></p>
                <p class="font-bold">Total Rp <?php echo e(number_format($order->grand_total, 0, ',', '.')); ?></p>
            </div>

            
            <div class="md:col-span-3">
                <p class="text-[11px] text-[#9a9a9a] mb-1">Pembayaran &middot; <?php echo e($order->payment_label); ?></p>
                <?php if($order->payment_proof): ?>
                    <a href="#" data-zoom="<?php echo e($order->proof_url); ?>" class="block w-28 h-28 bg-[#f2f2f2] overflow-hidden border border-[#ececec] hover:border-black transition">
                        <img src="<?php echo e($order->proof_url); ?>" alt="Bukti pembayaran" class="w-full h-full object-cover pointer-events-none">
                    </a>
                    <p class="text-[11px] text-[#9a9a9a] mt-2">Diunggah <?php echo e(optional($order->proof_uploaded_at)->format('d M, H:i')); ?><br>Klik gambar untuk memperbesar</p>
                <?php elseif($order->payment_type === 'cod'): ?>
                    <p class="text-xs text-[#6b6b6b]">Bayar di tempat saat barang diterima.</p>
                <?php else: ?>
                    <p class="text-xs text-[#9a9a9a]">Belum ada bukti pembayaran.</p>
                <?php endif; ?>
            </div>

            
            <div class="md:col-span-3">
                <p class="text-[11px] text-[#9a9a9a] mb-1">Tindakan</p>
                <?php if($order->status === 'pending' && ($order->payment_proof || $order->payment_type === 'cod')): ?>
                    <form action="<?php echo e(route('admin.orders.updateStatus', $order->id)); ?>" method="POST" class="mb-2">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="status" value="diproses">
                        <button type="submit" class="btn !py-2.5 !text-xs"><?php echo e($order->payment_proof ? 'Verifikasi & proses' : 'Proses pesanan'); ?></button>
                    </form>
                <?php endif; ?>
                <form action="<?php echo e(route('admin.orders.updateStatus', $order->id)); ?>" method="POST" class="space-y-1.5">
                    <?php echo csrf_field(); ?>
                    <select name="status" class="field !py-2 !text-xs">
                        <?php $__currentLoopData = \App\Http\Controllers\AdminController::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($st); ?>" <?php echo e($order->status === $st ? 'selected' : ''); ?>><?php echo e(ucfirst($st)); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <input type="text" name="tracking_number" value="<?php echo e($order->tracking_number); ?>" placeholder="No. resi" class="field !py-2 !text-xs">
                    <button type="submit" class="btn btn-light !py-2 !text-xs">Simpan</button>
                </form>
            </div>
        </div>

        <?php if(in_array($order->status, ['diproses', 'dikirim']) && $order->shipping_city): ?>
            <details class="border-t border-[#f0f0f0] px-5 py-4">
                <summary class="text-xs font-bold flex justify-between">Update lokasi paket (tracking) <span class="text-[#9a9a9a]"><?php echo e($order->events->count()); ?> riwayat</span></summary>
                <div class="grid md:grid-cols-2 gap-8 mt-5">
                    <form action="<?php echo e(route('admin.orders.addEvent', $order->id)); ?>" method="POST" class="space-y-2">
                        <?php echo csrf_field(); ?>
                        <select name="action" class="field !py-2 !text-xs">
                            <option value="tiba">Paket tiba di</option>
                            <option value="berangkat">Paket berangkat dari</option>
                            <option value="kurir">Paket sedang diantar kurir di</option>
                        </select>
                        <select name="location" class="field !py-2 !text-xs" required>
                            <?php $__currentLoopData = \App\Support\Shipping::hubsFor($order->shipping_city, $order->shipping_regency); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($hub); ?>"><?php echo e($hub); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <input type="text" name="note" placeholder="Catatan (opsional)" class="field !py-2 !text-xs">
                        <button type="submit" class="btn !py-2 !text-xs">Tambah update</button>
                    </form>
                    <ol class="text-xs space-y-3 border-l border-[#e0e0e0] pl-4">
                        <?php $__currentLoopData = $order->events->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><b><?php echo e($e->title); ?></b><br><span class="text-[#9a9a9a]"><?php echo e($e->created_at->format('d M, H:i')); ?></span></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ol>
                </div>
            </details>
        <?php endif; ?>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="card p-16 text-center text-[#9a9a9a] text-sm">Tidak ada pesanan pada filter ini.</div>
<?php endif; ?>
</div>

<div class="mt-8 text-xs"><?php echo e($orders->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\poser\resources\views/admin/orders.blade.php ENDPATH**/ ?>