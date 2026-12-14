<?php
    $a = $address ?? null;
    $curLabel = old('label', $a->label ?? 'Rumah');
?>
<form action="<?php echo e($action); ?>" method="POST" class="bg-white border border-[#ececec] rounded-2xl p-6 md:p-8 mb-6 space-y-5">
    <?php echo csrf_field(); ?>
    <?php if($a): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
    <h2 class="font-black uppercase tracking-tight"><?php echo e($a ? 'Ubah alamat' : 'Alamat baru'); ?></h2>

    <div>
        <span class="label">Label alamat</span>
        <div class="flex gap-2">
            <?php $__currentLoopData = ['Rumah', 'Kantor', 'Lainnya']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <label class="cursor-pointer">
                    <input type="radio" name="label" value="<?php echo e($l); ?>" class="peer sr-only" <?php echo e($curLabel === $l ? 'checked' : ''); ?>>
                    <span class="block px-5 py-2.5 border border-[#d6d6d6] rounded-xl text-xs font-bold peer-checked:bg-black peer-checked:text-white peer-checked:border-black hover:border-black transition"><?php echo e($l); ?></span>
                </label>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php $__errorArgs = ['label'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="err"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label class="label">Nama penerima</label>
            <input type="text" name="recipient" value="<?php echo e(old('recipient', $a->recipient ?? auth()->user()->name)); ?>" required class="field">
            <?php $__errorArgs = ['recipient'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="err"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div>
            <label class="label">Nomor HP penerima</label>
            <input type="text" name="phone" value="<?php echo e(old('phone', $a->phone ?? auth()->user()->phone)); ?>" placeholder="08xxxxxxxxxx" required class="field">
            <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="err"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
    </div>

    
    <?php echo $__env->make('partials.region-map-picker', [
        'provinceId'   => $a->province_id ?? '',
        'provinceName' => $a->province_name ?? ($a->city_info['province'] ?? ''),
        'regencyId'    => $a->regency_id ?? '',
        'regencyName'  => $a->regency_name ?? ($a->city_info['name'] ?? ''),
        'districtId'   => $a->district_id ?? '',
        'districtName' => $a->district_name ?? '',
        'villageId'    => $a->village_id ?? '',
        'villageName'  => $a->village_name ?? '',
        'postalCode'   => $a->postal_code ?? '',
        'latitude'     => $a->latitude ?? '',
        'longitude'    => $a->longitude ?? '',
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div>
        <label class="label">Detail alamat (jalan, nomor rumah, RT/RW, patokan)</label>
        <textarea name="address" rows="3" required placeholder="Contoh: Jl. Merdeka No. 12, RT 02/RW 04, depan masjid" class="field"><?php echo e(old('address', $a->address ?? '')); ?></textarea>
        <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="err"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <label class="flex items-center gap-2.5 text-xs cursor-pointer">
        <input type="checkbox" name="is_default" value="1" class="w-4 h-4 accent-black" <?php echo e(old('is_default', $a->is_default ?? false) ? 'checked' : ''); ?>>
        Jadikan alamat utama
    </label>

    <div class="flex gap-2">
        <button type="submit" class="btn !w-auto px-10">Simpan alamat</button>
        <a href="<?php echo e(route('account.addresses')); ?>" class="btn btn-light !w-auto px-8">Batal</a>
    </div>
</form>
<?php /**PATH C:\xampp\htdocs\poser\resources\views/account/_address_form.blade.php ENDPATH**/ ?>