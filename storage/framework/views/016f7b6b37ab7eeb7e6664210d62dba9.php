<?php $__env->startSection('title', 'CHECKOUT | POSER PATROL'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $subtotal = collect($cart)->sum(fn ($i) => $i['price'] * $i['quantity']);
    $hasAddr  = $addresses->count() > 0;
    $selected = old('address_id', $hasAddr ? optional($addresses->firstWhere('is_default', true) ?? $addresses->first())->id : 'new');
    $isNew    = !$hasAddr || (string) $selected === 'new';
?>
<div class="px-4 md:px-6 pt-10 max-w-6xl">
    <h1 class="sec-title text-2xl md:text-4xl font-black tracking-tighter uppercase mb-10">Checkout</h1>

    <form action="<?php echo e(route('checkout.process')); ?>" method="POST" class="grid md:grid-cols-5 gap-12" id="checkoutForm">
        <?php echo csrf_field(); ?>
        <div class="md:col-span-3 space-y-12">
            
            <section>
                <div class="flex items-baseline justify-between mb-5">
                    <h2 class="text-xs text-[#9a9a9a] uppercase font-bold">1 &mdash; Alamat pengiriman</h2>
                    <?php if($hasAddr): ?><a href="<?php echo e(route('account.addresses')); ?>" class="text-xs u-link hover:opacity-60">Kelola alamat</a><?php endif; ?>
                </div>

                <?php if($hasAddr): ?>
                    <div class="space-y-2 mb-3">
                        <?php $__currentLoopData = $addresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="block cursor-pointer">
                                <input type="radio" name="address_id" value="<?php echo e($a->id); ?>"
                                       data-city="<?php echo e($a->city); ?>"
                                       data-province="<?php echo e($a->province_name ?: ($a->city_info['province'] ?? '')); ?>"
                                       data-regency="<?php echo e($a->regency_name ?: ($a->city_info['name'] ?? '')); ?>"
                                       class="peer sr-only" <?php echo e((string) $selected === (string) $a->id ? 'checked' : ''); ?>>
                                <div class="flex items-start gap-4 border border-[#e0e0e0] rounded-2xl p-5 transition peer-checked:border-black peer-checked:bg-[#f7f7f7] hover:border-black">
                                    <span class="mt-1 w-4 h-4 rounded-full border border-black shrink-0"></span>
                                    <span class="flex-1 min-w-0 normal-case">
                                        <span class="flex flex-wrap items-center gap-2 mb-1">
                                            <b><?php echo e($a->recipient); ?></b>
                                            <span class="text-[10px] font-bold uppercase bg-[#efefef] px-2 py-0.5 rounded-full"><?php echo e($a->label); ?></span>
                                            <?php if($a->is_default): ?><span class="text-[10px] font-bold uppercase bg-black text-white px-2 py-0.5 rounded-full">Utama</span><?php endif; ?>
                                            <?php if($a->has_coordinates): ?><span class="text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200 px-2 py-0.5 rounded-full">&#128205; Pin Peta</span><?php endif; ?>
                                        </span>
                                        <span class="block text-xs text-[#6b6b6b]"><?php echo e($a->phone); ?></span>
                                        <span class="block text-xs text-[#444] mt-1 leading-relaxed"><?php echo e($a->address); ?></span>
                                        <span class="block text-xs text-[#6b6b6b] mt-0.5"><?php echo e($a->region_summary ?: (($a->city_info['name'] ?? '-') . ', ' . ($a->city_info['province'] ?? ''))); ?> <?php echo e($a->postal_code); ?></span>
                                    </span>
                                </div>
                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <label class="block cursor-pointer">
                            <input type="radio" name="address_id" value="new" class="peer sr-only" <?php echo e($isNew ? 'checked' : ''); ?>>
                            <div class="flex items-center gap-4 border border-dashed border-[#bdbdbd] rounded-2xl p-5 transition peer-checked:border-black peer-checked:border-solid peer-checked:bg-[#f7f7f7] hover:border-black">
                                <span class="w-4 h-4 rounded-full border border-black shrink-0"></span>
                                <b class="text-xs uppercase tracking-wide">Kirim ke alamat baru</b>
                            </div>
                        </label>
                    </div>
                <?php else: ?>
                    <input type="hidden" name="address_id" value="new">
                    <div class="bg-[#f7f7f7] rounded-2xl p-4 mb-5 text-xs normal-case text-[#6b6b6b]">Anda belum punya alamat tersimpan. Isi alamat lengkap &amp; pinpoint peta di bawah, lalu simpan agar checkout berikutnya otomatis terisi.</div>
                <?php endif; ?>

                
                <div id="newAddr" class="space-y-5 mt-5 <?php echo e($isNew ? '' : 'hidden'); ?>">
                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label class="label">Nama penerima</label>
                            <input type="text" name="shipping_name" value="<?php echo e(old('shipping_name', Auth::user()->name)); ?>" class="field">
                            <?php $__errorArgs = ['shipping_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="err"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div>
                            <label class="label">Nomor HP / WhatsApp</label>
                            <input type="text" name="shipping_phone" value="<?php echo e(old('shipping_phone', Auth::user()->phone)); ?>" placeholder="08xxxxxxxxxx" class="field">
                            <?php $__errorArgs = ['shipping_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="err"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    
                    <?php echo $__env->make('partials.region-map-picker', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <div>
                        <label class="label">Detail alamat (jalan, nomor rumah, RT/RW, patokan)</label>
                        <textarea name="shipping_address" rows="3" placeholder="Contoh: Jl. Merdeka No. 12, RT 02/RW 04, depan masjid" class="field"><?php echo e(old('shipping_address')); ?></textarea>
                        <?php $__errorArgs = ['shipping_address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="err"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <label class="flex items-center gap-2.5 text-xs cursor-pointer normal-case">
                        <input type="checkbox" name="save_address" value="1" class="w-4 h-4 accent-black" <?php echo e(old('save_address', '1') ? 'checked' : ''); ?>>
                        Simpan alamat &amp; titik peta ini ke buku alamat saya
                    </label>
                </div>
            </section>

            
            <section>
                <h2 class="text-xs text-[#9a9a9a] uppercase font-bold mb-5">2 &mdash; Layanan pengiriman</h2>
                <p class="text-xs text-[#9a9a9a]" id="courierHint">Pilih alamat atau wilayah tujuan untuk melihat tarif dan estimasi tiba.</p>
                <div id="courierBox" class="space-y-2"></div>
                <div id="routeBox" class="mt-6 hidden">
                    <p class="font-bold uppercase tracking-wide text-[11px] mb-3">Perkiraan rute transit</p>
                    <ol id="routeList" class="relative border-l border-[#d6d6d6] ml-1.5 space-y-3 text-xs"></ol>
                </div>
                <?php $__errorArgs = ['shipping_courier'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="err"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </section>

            
            <section>
                <h2 class="text-xs text-[#9a9a9a] uppercase font-bold mb-5">3 &mdash; Metode pembayaran</h2>
                <div class="space-y-2">
                    <?php $__currentLoopData = config('payment.methods'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="block cursor-pointer">
                            <input type="radio" name="payment_method" value="<?php echo e($key); ?>" class="peer sr-only" <?php echo e(old('payment_method', 'QRIS') === $key ? 'checked' : ''); ?>>
                            <div class="flex items-start gap-4 border border-[#e0e0e0] rounded-2xl p-5 transition peer-checked:border-black peer-checked:bg-[#f7f7f7] hover:border-black">
                                <span class="mt-1 w-4 h-4 rounded-full border border-black shrink-0"></span>
                                <span><span class="block font-bold uppercase text-xs tracking-wide"><?php echo e($m['label']); ?></span><span class="block mt-1 text-xs text-[#6b6b6b] normal-case"><?php echo e($m['desc']); ?></span></span>
                            </div>
                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php $__errorArgs = ['payment_method'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="err"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </section>

            <button type="submit" class="btn" id="submitBtn">Buat pesanan</button>
        </div>

        <aside class="md:col-span-2 h-fit md:sticky md:top-40">
            <h2 class="text-xs text-[#9a9a9a] uppercase font-bold mb-5">Ringkasan</h2>
            <div class="space-y-4">
                <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $src = $item['image'] ?? null; if ($src && !\Illuminate\Support\Str::startsWith($src, ['http', '/'])) { $src = asset('storage/' . $src); } ?>
                    <div class="flex gap-4 text-xs">
                        <div class="w-16 h-16 bg-[#f4f4f4] shrink-0 overflow-hidden"><?php if($src): ?><img src="<?php echo e($src); ?>" alt="" class="w-full h-full object-cover"><?php endif; ?></div>
                        <div class="flex-1 min-w-0">
                            <span class="block truncate font-bold"><?php echo e($item['name']); ?></span>
                            <?php if(!empty($item['part'])): ?><span class="inline-block text-[9px] font-bold uppercase bg-black text-white px-1.5 py-0.5 rounded-full mb-0.5"><?php echo e($item['part']); ?></span><?php endif; ?>
                            <span class="block text-[#9a9a9a]"><?php if(!empty($item['size'])): ?>Ukuran <?php echo e($item['size']); ?> &middot; <?php endif; ?><?php echo e($item['quantity']); ?> x Rp <?php echo e(number_format($item['price'], 0, ',', '.')); ?></span>
                        </div>
                        <span class="shrink-0 font-bold">Rp <?php echo e(number_format($item['price'] * $item['quantity'], 0, ',', '.')); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="mt-6 pt-4 border-t border-[#e6e6e6] space-y-2 text-sm">
                <div class="flex justify-between"><span>Subtotal</span><span>Rp <?php echo e(number_format($subtotal, 0, ',', '.')); ?></span></div>
                <div class="flex justify-between"><span>Ongkir</span><span id="shipCost" class="text-[#9a9a9a]">-</span></div>
                <div class="flex justify-between pt-3 border-t border-black font-black text-base"><span>Total</span><span id="grandTotal">Rp <?php echo e(number_format($subtotal, 0, ',', '.')); ?></span></div>
            </div>
            <p class="mt-4 text-[11px] text-[#9a9a9a] normal-case">Berat paket: <?php echo e(number_format($weight / 1000, 1, ',', '.')); ?> kg. Estimasi tiba adalah perkiraan.</p>
        </aside>
    </form>
</div>

<script>
(function () {
    var subtotal = <?php echo e((int) $subtotal); ?>;
    var form = document.getElementById('checkoutForm');
    var newBox = document.getElementById('newAddr');
    var box = document.getElementById('courierBox'), hint = document.getElementById('courierHint');
    var routeBox = document.getElementById('routeBox'), routeList = document.getElementById('routeList');
    var shipCost = document.getElementById('shipCost'), grand = document.getElementById('grandTotal');
    var oldCourier = <?php echo json_encode(old('shipping_courier'), 15, 512) ?>;
    var lastQueryKey = '';
    var rp = function (n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); };

    function addrRadio() { return form.querySelector('input[name="address_id"]:checked'); }
    function isNew() { var r = addrRadio(); return !r || r.value === 'new'; }

    function getDestinationParams() {
        var r = addrRadio();
        if (r && r.value !== 'new') {
            return {
                city: r.getAttribute('data-city') || '',
                province: r.getAttribute('data-province') || '',
                regency: r.getAttribute('data-regency') || ''
            };
        }
        var provInput = newBox.querySelector('[data-role="province-name"]');
        var regInput  = newBox.querySelector('[data-role="regency-name"]');
        return {
            city: '',
            province: provInput ? provInput.value : '',
            regency: regInput ? regInput.value : ''
        };
    }

    function syncAddress() {
        var n = isNew();
        newBox.classList.toggle('hidden', !n);
        newBox.querySelectorAll('input, select, textarea').forEach(function (el) {
            // Jangan aktifkan kembali select wilayah yang memang masih menunggu pilihan induknya
            if (!n) {
                el.disabled = true;
            } else if (!el.matches('[data-role="regency"], [data-role="district"], [data-role="village"]') || el.options.length > 1) {
                el.disabled = false;
            }
            if (el.name === 'shipping_name' || el.name === 'shipping_phone' || el.name === 'shipping_address') {
                el.required = n;
            }
        });
    }

    function setCost(c) {
        shipCost.textContent = c === null ? '-' : (c === 0 ? 'GRATIS' : rp(c));
        shipCost.className = c === null ? 'text-[#9a9a9a]' : '';
        grand.textContent = rp(subtotal + (c || 0));
    }

    function load(force) {
        var dest = getDestinationParams();
        var qKey = dest.city + '|' + dest.province + '|' + dest.regency;
        if (!force && qKey === lastQueryKey) return;
        lastQueryKey = qKey;

        box.innerHTML = ''; routeBox.classList.add('hidden'); setCost(null);
        if (!dest.city && !dest.province && !dest.regency) {
            hint.textContent = 'Pilih alamat atau provinsi & kabupaten/kota tujuan untuk melihat tarif dan estimasi tiba.';
            hint.style.display = '';
            return;
        }
        hint.textContent = 'Menghitung...'; hint.style.display = '';
        var url = '<?php echo e(route('shipping.estimate')); ?>?city=' + encodeURIComponent(dest.city)
                + '&province=' + encodeURIComponent(dest.province)
                + '&regency=' + encodeURIComponent(dest.regency);

        fetch(url)
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (d.error) { hint.textContent = d.error; return; }
                hint.style.display = 'none';
                d.options.forEach(function (o, i) {
                    var checked = (oldCourier ? oldCourier === o.key : i === 0);
                    var label = document.createElement('label');
                    label.className = 'block cursor-pointer';
                    label.innerHTML = '<input type="radio" name="shipping_courier" value="' + o.key + '" class="peer sr-only" ' + (checked ? 'checked' : '') + ' required>' +
                        '<div class="flex items-center justify-between gap-4 border border-[#e0e0e0] rounded-2xl p-5 transition peer-checked:border-black peer-checked:bg-[#f7f7f7] hover:border-black">' +
                        '<div><span class="block font-bold uppercase text-xs tracking-wide">' + o.label + '</span><span class="block mt-1 text-xs text-[#6b6b6b] normal-case">Tiba ' + o.eta + ' (' + o.min + '-' + o.max + ' hari kerja)</span></div>' +
                        '<span class="font-bold">' + (o.cost === 0 ? 'GRATIS' : rp(o.cost)) + '</span></div>';
                    label.querySelector('input').addEventListener('change', function () { setCost(o.cost); });
                    box.appendChild(label);
                    if (checked) setCost(o.cost);
                });
                routeList.innerHTML = '';
                d.route.forEach(function (s, i) {
                    var li = document.createElement('li');
                    li.className = 'pl-5 relative normal-case';
                    var last = i === d.route.length - 1;
                    li.innerHTML = '<span class="absolute -left-[5px] top-0.5 w-2.5 h-2.5 rounded-full ' + (i === 0 || last ? 'bg-black' : 'bg-white border border-black') + '"></span>' + s;
                    routeList.appendChild(li);
                });
                routeBox.classList.remove('hidden');
            })
            .catch(function () { hint.textContent = 'Gagal memuat estimasi. Muat ulang halaman.'; });
    }

    form.querySelectorAll('input[name="address_id"]').forEach(function (r) {
        r.addEventListener('change', function () { oldCourier = null; syncAddress(); load(true); });
    });
    if (newBox) {
        newBox.addEventListener('region:changed', function () {
            if (isNew()) { oldCourier = null; load(false); }
        });
    }
    syncAddress();
    load(true);
})();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\poser\resources\views/cart/checkout.blade.php ENDPATH**/ ?>