<?php
    $map = [
        'pending'    => ['Menunggu pembayaran', 'bg-amber-50 text-amber-700',   'bg-amber-500'],
        'diproses'   => ['Diproses',            'bg-blue-50 text-blue-700',     'bg-blue-500'],
        'dikirim'    => ['Dikirim',             'bg-indigo-50 text-indigo-700', 'bg-indigo-500'],
        'selesai'    => ['Selesai',             'bg-emerald-50 text-emerald-700', 'bg-emerald-500'],
        'dibatalkan' => ['Dibatalkan',          'bg-neutral-100 text-neutral-500', 'bg-neutral-400'],
    ];
    if ($status === 'pending' && !empty($proof)) {
        $map['pending'] = ['Menunggu verifikasi', 'bg-sky-50 text-sky-700', 'bg-sky-500'];
    }
    [$label, $cls, $dot] = $map[$status] ?? [ucfirst($status), 'bg-neutral-100 text-neutral-600', 'bg-neutral-400'];
?>
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold normal-case whitespace-nowrap <?php echo e($cls); ?>"><i class="w-1.5 h-1.5 rounded-full not-italic <?php echo e($dot); ?>"></i><?php echo e($label); ?></span>
<?php /**PATH C:\xampp\htdocs\poser\resources\views/partials/status.blade.php ENDPATH**/ ?>