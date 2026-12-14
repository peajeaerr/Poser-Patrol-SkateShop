<?php $__env->startSection('title', 'ALAMAT SAYA | POSER PATROL'); ?>

<?php $__env->startSection('account'); ?>
<?php echo $__env->make('account._completion', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl md:text-2xl font-black tracking-tighter uppercase">Alamat Saya</h1>
        <p class="text-xs text-[#9a9a9a] mt-1">Alamat lengkap beserta titik peta otomatis dipakai saat checkout.</p>
    </div>
    <?php if(!$adding && !$editing): ?>
        <a href="<?php echo e(route('account.addresses', ['new' => 1])); ?>" class="btn !w-auto px-6 !py-3 !text-xs">+ Tambah alamat baru</a>
    <?php endif; ?>
</div>

<?php if($editing): ?>
    <?php echo $__env->make('account._address_form', ['address' => $editing, 'action' => route('account.addresses.update', $editing->id)], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php elseif($adding): ?>
    <?php echo $__env->make('account._address_form', ['address' => null, 'action' => route('account.addresses.store')], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php endif; ?>

<div class="space-y-3">
    <?php $__empty_1 = true; $__currentLoopData = $addresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="bg-white border rounded-2xl p-5 md:p-6 <?php echo e($a->is_default ? 'border-black' : 'border-[#ececec]'); ?>">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span class="text-[10px] font-bold uppercase bg-[#efefef] px-2.5 py-1 rounded-full"><?php echo e($a->label); ?></span>
                        <?php if($a->is_default): ?><span class="text-[10px] font-bold uppercase bg-black text-white px-2.5 py-1 rounded-full">Utama</span><?php endif; ?>
                        <?php if($a->has_coordinates): ?>
                            <a href="<?php echo e($a->map_url); ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-1 rounded-full hover:bg-emerald-100 transition">
                                &#128205; Pin Peta Tersimpan
                            </a>
                        <?php endif; ?>
                    </div>
                    <p class="font-bold"><?php echo e($a->recipient); ?> <span class="font-medium text-[#6b6b6b]">&middot; <?php echo e($a->phone); ?></span></p>
                    <p class="text-sm text-[#444] mt-1 leading-relaxed"><?php echo e($a->address); ?></p>
                    <p class="text-xs text-[#6b6b6b] mt-1"><?php echo e($a->region_summary ?: (($a->city_info['name'] ?? '-') . ', ' . ($a->city_info['province'] ?? ''))); ?> <?php echo e($a->postal_code); ?></p>
                </div>
                <div class="flex flex-col items-end gap-2 text-xs">
                    <div class="flex gap-4">
                        <a href="<?php echo e(route('account.addresses', ['edit' => $a->id])); ?>" class="u-link hover:opacity-60">Ubah</a>
                        <form action="<?php echo e(route('account.addresses.destroy', $a->id)); ?>" method="POST" onsubmit="return confirm('Hapus alamat ini?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button type="submit" class="u-link text-red-600 hover:opacity-60">Hapus</button></form>
                    </div>
                    <?php if (! ($a->is_default)): ?>
                        <form action="<?php echo e(route('account.addresses.default', $a->id)); ?>" method="POST"><?php echo csrf_field(); ?><button type="submit" class="border border-[#d6d6d6] rounded-lg px-3 py-2 font-bold hover:border-black transition">Jadikan utama</button></form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <?php if (! ($adding)): ?>
            <div class="bg-white border border-[#ececec] rounded-2xl p-12 text-center text-sm text-[#9a9a9a]">Belum ada alamat tersimpan.</div>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.account', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\poser\resources\views/account/addresses.blade.php ENDPATH**/ ?>