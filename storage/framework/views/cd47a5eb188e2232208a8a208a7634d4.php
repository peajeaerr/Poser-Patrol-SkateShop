<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan <?php echo e($from->format('d M Y')); ?> - <?php echo e($to->format('d M Y')); ?> | Poser Patrol</title>
    <style>
        @page { size: A4; margin: 18mm 16mm; }
        * { box-sizing: border-box; }
        body { font-family: "Helvetica Neue", Helvetica, Arial, sans-serif; font-size: 11.5px; color: #111; margin: 0; padding: 32px; }
        .bar { display:flex; justify-content:space-between; align-items:flex-end; border-bottom: 2px solid #000; padding-bottom: 14px; margin-bottom: 22px; }
        h1 { margin:0; font-size: 22px; letter-spacing: -0.03em; text-transform: uppercase; }
        .muted { color:#777; font-size: 11px; }
        .kpis { display:grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 26px; }
        .kpi { border:1px solid #e3e3e3; padding: 12px 14px; }
        .kpi small { display:block; color:#888; font-size:10px; margin-bottom:6px; text-transform:uppercase; letter-spacing:.04em; }
        .kpi b { font-size: 16px; letter-spacing:-0.02em; }
        h2 { font-size: 11px; text-transform: uppercase; letter-spacing:.06em; color:#888; margin: 26px 0 8px; }
        table { width:100%; border-collapse: collapse; }
        th { text-align:left; font-size:10px; color:#888; text-transform:uppercase; padding: 8px 8px 8px 0; border-bottom:1px solid #000; }
        td { padding: 8px 8px 8px 0; border-bottom:1px solid #eee; vertical-align: top; }
        td.r, th.r { text-align:right; }
        tfoot td { border-top: 2px solid #000; border-bottom:none; font-weight:700; padding-top: 10px; }
        .two { display:grid; grid-template-columns: 1fr 1fr; gap: 28px; }
        .foot { margin-top: 30px; padding-top: 10px; border-top:1px solid #e3e3e3; color:#999; font-size:10px; display:flex; justify-content:space-between; }
        .noprint { margin-bottom: 18px; }
        .noprint button { background:#000; color:#fff; border:0; padding: 10px 18px; cursor:pointer; font-size:12px; }
        @media print { .noprint { display:none; } body { padding:0; } }
    </style>
</head>
<body>
<?php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); ?>
    <div class="noprint"><button onclick="window.print()">Cetak / Simpan sebagai PDF</button></div>

    <div class="bar">
        <div>
            <h1>Poser Patrol Skateshop</h1>
            <div class="muted">Laporan penjualan &middot; <?php echo e($from->format('d M Y')); ?> &ndash; <?php echo e($to->format('d M Y')); ?></div>
        </div>
        <div class="muted" style="text-align:right">Dicetak <?php echo e(now()->format('d M Y, H:i')); ?></div>
    </div>

    <div class="kpis">
        <div class="kpi"><small>Total pendapatan</small><b><?php echo e($rp($totalIncome)); ?></b></div>
        <div class="kpi"><small>Pesanan selesai</small><b><?php echo e($orderCount); ?></b></div>
        <div class="kpi"><small>Rata-rata / pesanan</small><b><?php echo e($rp($avgOrder)); ?></b></div>
        <div class="kpi"><small>Item terjual</small><b><?php echo e($itemsSold); ?></b></div>
    </div>

    <div class="two">
        <div>
            <h2>Produk terlaris</h2>
            <table>
                <thead><tr><th>Produk</th><th class="r">Qty</th><th class="r">Pendapatan</th></tr></thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $topProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr><td><?php echo e($tp['name']); ?></td><td class="r"><?php echo e($tp['qty']); ?></td><td class="r"><?php echo e($rp($tp['revenue'])); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="3" class="muted">Belum ada data.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div>
            <h2>Metode pembayaran</h2>
            <table>
                <thead><tr><th>Metode</th><th class="r">Pesanan</th><th class="r">Total</th></tr></thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $methods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr><td><?php echo e($m['label']); ?></td><td class="r"><?php echo e($m['count']); ?></td><td class="r"><?php echo e($rp($m['sum'])); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="3" class="muted">Belum ada data.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <h2>Rincian transaksi</h2>
    <table>
        <thead><tr><th>No</th><th>Tanggal</th><th>No. Order</th><th>Pelanggan</th><th>Metode</th><th class="r">Total</th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $completedOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($i + 1); ?></td>
                <td><?php echo e($o->created_at->format('d/m/Y H:i')); ?></td>
                <td><?php echo e($o->order_number); ?></td>
                <td><?php echo e($o->shipping_name); ?></td>
                <td><?php echo e($o->payment_label); ?></td>
                <td class="r"><?php echo e($rp($o->total_amount)); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="muted" style="text-align:center;padding:24px">Belum ada transaksi selesai pada periode ini.</td></tr>
        <?php endif; ?>
        </tbody>
        <?php if($completedOrders->count()): ?>
            <tfoot><tr><td colspan="5">Total pendapatan</td><td class="r"><?php echo e($rp($totalIncome)); ?></td></tr></tfoot>
        <?php endif; ?>
    </table>

    <div class="foot"><span>Poser Patrol Skateshop</span><span>Dokumen dibuat otomatis oleh sistem</span></div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\poser\resources\views/admin/reports_pdf.blade.php ENDPATH**/ ?>