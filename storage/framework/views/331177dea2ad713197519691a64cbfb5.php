<?php
    $events  = $order->events;
    $stops   = $order->route_stops;
    $handed  = $events->contains(fn ($e) => str_contains($e->title, 'diserahkan ke kurir'));
    $visited = [];
    foreach ($stops as $i => $stop) {
        $visited[$i] = ($i === 0 && $handed)
            || ($i === count($stops) - 1 && $order->status === 'selesai')
            || $events->contains(fn ($e) => $e->location === $stop);
    }
    $lastVisited = collect($visited)->filter()->keys()->max();
?>

<div class="grid md:grid-cols-5 gap-10">
    
    <div class="md:col-span-3">
        <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
            <h2 class="text-xs text-[#9a9a9a] uppercase font-bold">Status pengiriman</h2>
            <?php if($order->tracking_number): ?>
                <span class="text-xs normal-case"><?php echo e($order->courier_label); ?> &middot; Resi <b><?php echo e($order->tracking_number); ?></b>
                    <button type="button" data-copy="<?php echo e($order->tracking_number); ?>" class="u-link ml-1 hover:opacity-60">Salin</button></span>
            <?php endif; ?>
        </div>

        <?php if($order->eta_text && !in_array($order->status, ['selesai', 'dibatalkan'])): ?>
            <div class="bg-[#f7f7f7] p-4 mb-6 text-xs normal-case">
                <span class="text-[#9a9a9a] uppercase font-bold text-[10px] tracking-wide block mb-1">Estimasi tiba</span>
                <span class="text-base font-black tracking-tight"><?php echo e($order->eta_text); ?></span>
                <span class="text-[#6b6b6b] block mt-1">ke <?php echo e($order->city_info['name'] ?? '-'); ?> &middot; layanan <?php echo e($order->courier_label); ?>. Perkiraan, dapat berubah sesuai kondisi kurir.</span>
            </div>
        <?php endif; ?>

        <ol class="relative border-l border-[#d6d6d6] ml-2 space-y-6">
            <?php $__empty_1 = true; $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <li class="pl-6 relative normal-case">
                    <span class="absolute -left-[6px] top-1 w-3 h-3 rounded-full <?php echo e($i === 0 ? 'bg-black ring-4 ring-black/10' : 'bg-[#cfcfcf]'); ?>"></span>
                    <p class="font-bold <?php echo e($i === 0 ? '' : 'text-[#6b6b6b]'); ?>"><?php echo e($e->title); ?></p>
                    <?php if($e->note): ?><p class="text-xs text-[#6b6b6b] mt-0.5"><?php echo e($e->note); ?></p><?php endif; ?>
                    <p class="text-[11px] text-[#9a9a9a] mt-1"><?php echo e($e->created_at->format('d M Y, H:i')); ?><?php if($e->location): ?> &middot; <?php echo e($e->location); ?><?php endif; ?></p>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <li class="pl-6 text-xs text-[#9a9a9a] normal-case">Belum ada pembaruan.</li>
            <?php endif; ?>
        </ol>
    </div>

    
    <div class="md:col-span-2">
        <h2 class="text-xs text-[#9a9a9a] uppercase font-bold mb-6">Rute transit paket</h2>
        <?php if(count($stops) > 0): ?>
            <ol class="space-y-0 normal-case">
                <?php $__currentLoopData = $stops; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $stop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="flex gap-4">
                        <div class="flex flex-col items-center">
                            <span class="w-3 h-3 rounded-full mt-1 <?php echo e($visited[$i] ? 'bg-black' : 'border border-[#bdbdbd] bg-white'); ?> <?php echo e($i === $lastVisited ? 'ring-4 ring-black/10' : ''); ?>"></span>
                            <?php if(!$loop->last): ?><span class="w-px flex-1 min-h-[28px] <?php echo e(($visited[$i] && ($visited[$i + 1] ?? false)) ? 'bg-black' : 'bg-[#e0e0e0]'); ?>"></span><?php endif; ?>
                        </div>
                        <div class="pb-5 text-xs <?php echo e($visited[$i] ? 'font-bold' : 'text-[#9a9a9a]'); ?>"><?php echo e($stop); ?><?php if($i === $lastVisited && !in_array($order->status, ['selesai', 'dibatalkan'])): ?> <span class="block font-medium text-[#6b6b6b]">Posisi terakhir</span><?php endif; ?></div>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ol>
            <p class="text-[11px] text-[#9a9a9a] normal-case mt-2">Rute di atas adalah perkiraan titik transit dari <?php echo e(config('shipping.origin.city')); ?> ke <?php echo e($order->city_info['name'] ?? 'tujuan'); ?>.</p>
        <?php else: ?>
            <p class="text-xs text-[#9a9a9a] normal-case">Data rute belum tersedia untuk pesanan ini.</p>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\poser\resources\views/orders/_tracking.blade.php ENDPATH**/ ?>