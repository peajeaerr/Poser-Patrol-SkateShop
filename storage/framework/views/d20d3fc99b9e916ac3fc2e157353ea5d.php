<?php $__env->startSection('title', 'DASHBOARD | ADMIN'); ?>

<?php $__env->startSection('admin'); ?>
<div class="flex flex-wrap items-end justify-between gap-4 mb-8">
    <div>
        <p class="text-[11px] uppercase font-bold text-[#9a9a9a] mb-1"><?php echo e(now()->format('l, d F Y')); ?></p>
        <h1 class="text-2xl md:text-3xl font-black tracking-tighter">Dashboard</h1>
    </div>
    <a href="<?php echo e(route('admin.orders', ['status' => 'verifikasi'])); ?>" class="text-xs underline underline-offset-4 hover:opacity-60">Lihat pesanan perlu verifikasi &rarr;</a>
</div>


<div class="grid grid-cols-2 xl:grid-cols-4 gap-3 mb-3">
    <div class="card p-5">
        <p class="text-[11px] text-[#9a9a9a] mb-3">Pendapatan bulan ini</p>
        <p class="text-xl md:text-2xl font-black tracking-tighter">Rp <?php echo e(number_format($revenueMonth, 0, ',', '.')); ?></p>
        <p class="text-[11px] mt-2 <?php echo e(is_null($revenueChange) ? 'text-[#9a9a9a]' : ($revenueChange >= 0 ? 'text-emerald-600' : 'text-red-600')); ?>">
            <?php if(is_null($revenueChange)): ?> Belum ada pembanding <?php else: ?> <?php echo e($revenueChange >= 0 ? '+' : ''); ?><?php echo e(number_format($revenueChange, 1, ',', '.')); ?>% vs bulan lalu <?php endif; ?>
        </p>
    </div>
    <a href="<?php echo e(route('admin.orders', ['status' => 'verifikasi'])); ?>" class="card p-5 hover:border-black transition">
        <p class="text-[11px] text-[#9a9a9a] mb-3">Perlu verifikasi</p>
        <p class="text-2xl font-black tracking-tighter"><?php echo e($awaitingVerification->count()); ?></p>
        <p class="text-[11px] mt-2 text-[#9a9a9a]">Bukti bayar masuk</p>
    </a>
    <a href="<?php echo e(route('admin.orders', ['status' => 'diproses'])); ?>" class="card p-5 hover:border-black transition">
        <p class="text-[11px] text-[#9a9a9a] mb-3">Siap dikirim</p>
        <p class="text-2xl font-black tracking-tighter"><?php echo e($toShip); ?></p>
        <p class="text-[11px] mt-2 text-[#9a9a9a]">Status diproses</p>
    </a>
    <a href="<?php echo e(route('admin.orders', ['status' => 'menunggu'])); ?>" class="card p-5 hover:border-black transition">
        <p class="text-[11px] text-[#9a9a9a] mb-3">Belum dibayar</p>
        <p class="text-2xl font-black tracking-tighter"><?php echo e($awaitingPayment); ?></p>
        <p class="text-[11px] mt-2 text-[#9a9a9a]">Menunggu pelanggan</p>
    </a>
</div>


<div class="grid xl:grid-cols-3 gap-3 mb-3">
    <div class="card p-6 xl:col-span-2">
        <div class="flex justify-between items-baseline mb-6">
            <h2 class="font-bold">Penjualan 14 hari terakhir</h2>
            <span class="text-[11px] text-[#9a9a9a]">Pesanan dibayar</span>
        </div>
        <?php echo $__env->make('admin._chart', ['series' => $series], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
    <div class="card p-6">
        <h2 class="font-bold mb-5">Ringkasan toko</h2>
        <dl class="divide-y divide-[#f0f0f0] text-sm">
            <div class="flex justify-between py-3"><dt class="text-[#8a8a8a]">Produk</dt><dd class="font-bold"><?php echo e($totalProducts); ?></dd></div>
            <div class="flex justify-between py-3"><dt class="text-[#8a8a8a]">Pelanggan</dt><dd class="font-bold"><?php echo e($totalCustomers); ?></dd></div>
            <div class="flex justify-between py-3"><dt class="text-[#8a8a8a]">Total pesanan</dt><dd class="font-bold"><?php echo e($totalOrders); ?></dd></div>
        </dl>
        <div class="mt-6 space-y-2">
            <a href="<?php echo e(route('products.create')); ?>" class="btn !py-3 !text-xs">Tambah produk</a>
            <a href="<?php echo e(route('admin.reports')); ?>" class="btn btn-light !py-3 !text-xs">Lihat laporan</a>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-3 mb-3">
    
    <div class="card p-6">
        <div class="flex justify-between items-baseline mb-4">
            <h2 class="font-bold">Menunggu verifikasi</h2>
            <a href="<?php echo e(route('admin.orders', ['status' => 'verifikasi'])); ?>" class="text-[11px] underline underline-offset-4">Semua</a>
        </div>
        <?php $__empty_1 = true; $__currentLoopData = $awaitingVerification; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex items-center justify-between gap-4 py-3 border-t border-[#f0f0f0]">
                <div class="min-w-0">
                    <p class="font-bold truncate"><?php echo e($o->order_number); ?></p>
                    <p class="text-[11px] text-[#8a8a8a] truncate"><?php echo e($o->shipping_name); ?> &middot; <?php echo e($o->payment_label); ?></p>
                </div>
                <div class="text-right shrink-0">
                    <p class="font-bold">Rp <?php echo e(number_format($o->grand_total, 0, ',', '.')); ?></p>
                    <a href="<?php echo e(route('admin.orders', ['status' => 'verifikasi', 'q' => $o->order_number])); ?>" class="text-[11px] underline underline-offset-4">Periksa</a>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-[#9a9a9a] text-xs py-6 border-t border-[#f0f0f0]">Tidak ada pembayaran yang perlu diverifikasi.</p>
        <?php endif; ?>
    </div>

    
    <div class="card p-6">
        <div class="flex justify-between items-baseline mb-4">
            <h2 class="font-bold">Stok menipis</h2>
            <a href="<?php echo e(route('admin.products')); ?>" class="text-[11px] underline underline-offset-4">Semua produk</a>
        </div>
        <?php $__empty_1 = true; $__currentLoopData = $lowStockProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex items-center gap-3 py-3 border-t border-[#f0f0f0]">
                <div class="w-10 h-10 bg-[#f2f2f2] shrink-0 overflow-hidden">
                    <?php if($p->image_url): ?><img src="<?php echo e($p->image_url); ?>" alt="" class="w-full h-full object-cover"><?php endif; ?>
                </div>
                <a href="<?php echo e(route('products.edit', $p->id)); ?>" class="flex-1 min-w-0 truncate hover:opacity-60"><?php echo e($p->name); ?></a>
                <span class="text-[11px] font-bold px-2 py-1 <?php echo e($p->stock <= 0 ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700'); ?>"><?php echo e($p->stock <= 0 ? 'Habis' : 'Sisa ' . $p->stock); ?></span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-[#9a9a9a] text-xs py-6 border-t border-[#f0f0f0]">Semua stok aman.</p>
        <?php endif; ?>
    </div>
</div>


<div class="card p-6">
    <div class="flex justify-between items-baseline mb-2">
        <h2 class="font-bold">Pesanan terbaru</h2>
        <a href="<?php echo e(route('admin.orders')); ?>" class="text-[11px] underline underline-offset-4">Semua pesanan</a>
    </div>
    <div class="overflow-x-auto">
        <table class="tbl w-full text-[13px] min-w-[560px]">
            <thead><tr><th>Order</th><th>Pelanggan</th><th>Metode</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><span class="font-bold"><?php echo e($o->order_number); ?></span><br><span class="text-[11px] text-[#9a9a9a]"><?php echo e($o->created_at->format('d M Y, H:i')); ?></span></td>
                    <td><?php echo e($o->shipping_name); ?></td>
                    <td><?php echo e($o->payment_label); ?></td>
                    <td class="font-bold">Rp <?php echo e(number_format($o->grand_total, 0, ',', '.')); ?></td>
                    <td><?php echo $__env->make('partials.status', ['status' => $o->status, 'proof' => $o->payment_proof], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5" class="text-[#9a9a9a]">Belum ada transaksi.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\poser\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>