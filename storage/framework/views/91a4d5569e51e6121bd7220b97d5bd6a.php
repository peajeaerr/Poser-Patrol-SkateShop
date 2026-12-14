<?php $__env->startSection('title', $product->name . ' | Poser Patrol'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $isAdmin = auth()->check() && auth()->user()->role === 'admin';
    $cityGroups = [];
    foreach (\App\Support\Shipping::cities() as $ck => $c) { $cityGroups[$c['province']][$ck] = $c; }
    ksort($cityGroups);
    $inStock = $product->stock > 0;
?>
<div class="px-4 md:px-6 pt-6">
    <nav class="text-[11px] text-[#9a9a9a] mb-5">
        <a href="<?php echo e(route('products.index')); ?>" class="hover:text-black">Home</a> &nbsp;/&nbsp;
        <a href="<?php echo e(route('products.index', ['category' => $product->category])); ?>" class="hover:text-black"><?php echo e(\App\Support\Catalog::label($product->category)); ?></a>
        <?php if($product->subcategory): ?> &nbsp;/&nbsp; <a href="<?php echo e(route('products.index', ['category' => $product->category, 'subcategory' => $product->subcategory])); ?>" class="hover:text-black"><?php echo e(\App\Support\Catalog::subLabel($product->category, $product->subcategory)); ?></a> <?php endif; ?>
    </nav>

    <div class="md:flex gap-12 lg:gap-16">
        
        <div class="md:w-1/2 lg:w-3/5">
            <div class="relative aspect-square bg-[#f4f4f4] overflow-hidden !rounded-3xl">
                <?php if($product->image_url): ?>
                    <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover">
                <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center text-[#c4c4c4] text-xs">Tanpa foto</div>
                <?php endif; ?>
                <div class="absolute top-3 left-3 flex flex-col gap-1 items-start">
                    <?php if($product->on_sale): ?><span class="bg-black text-white text-[11px] font-bold px-3 py-1 uppercase rounded-full">-<?php echo e($product->discount_percent); ?>%</span><?php endif; ?>
                    <?php if($product->is_new): ?><span class="bg-white text-black border border-black text-[11px] font-bold px-3 py-1 uppercase rounded-full">Baru</span><?php endif; ?>
                </div>
            </div>
        </div>

        
        <div class="md:w-1/2 lg:w-2/5 mt-8 md:mt-0">
            <?php if($product->brand): ?>
                <a href="<?php echo e(route('products.index', ['brand' => [$product->brand]])); ?>" class="text-[11px] uppercase tracking-widest text-[#9a9a9a] hover:text-black"><?php echo e($product->brand); ?></a>
            <?php endif; ?>
            <h1 class="text-2xl md:text-3xl font-black tracking-tighter leading-tight mt-1"><?php echo e($product->name); ?></h1>

            <a href="#reviews" class="inline-flex items-center gap-2 mt-3 text-xs hover:opacity-60">
                <?php echo $__env->make('partials.stars', ['value' => $product->reviews_avg_rating], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <span class="text-[#6b6b6b]"><?php echo e($product->reviews_count > 0 ? number_format($product->reviews_avg_rating, 1) . ' (' . $product->reviews_count . ' ulasan)' : 'Belum ada ulasan'); ?></span>
            </a>

            <p class="mt-5 flex items-baseline gap-3">
                <span class="text-2xl font-black tracking-tighter">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></span>
                <?php if($product->on_sale): ?><span class="text-[#9a9a9a] line-through">Rp <?php echo e(number_format($product->compare_price, 0, ',', '.')); ?></span><?php endif; ?>
            </p>

            
            <?php if($isAdmin): ?>
                <div class="mt-8 space-y-2">
                    <a href="<?php echo e(route('products.edit', $product->id)); ?>" class="btn">Edit produk</a>
                    <form action="<?php echo e(route('products.destroy', $product->id)); ?>" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-light">Hapus produk</button>
                    </form>
                </div>
            <?php else: ?>
                <form action="<?php echo e(route('cart.add', $product->id)); ?>" method="POST" class="mt-7" id="buyForm">
                    <?php echo csrf_field(); ?>
                    <?php if($product->has_sizes): ?>
                        <div class="mb-6">
                            <div class="flex justify-between items-baseline mb-2">
                                <span class="label !mb-0">Pilih ukuran</span>
                                <?php if(!$inStock): ?><span class="text-xs text-red-600">Semua ukuran habis</span><?php endif; ?>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <?php $__currentLoopData = $product->sizes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $ok = ($s['stock'] ?? 0) > 0; ?>
                                    <label class="<?php echo e($ok ? 'cursor-pointer' : 'cursor-not-allowed'); ?>">
                                        <input type="radio" name="size" value="<?php echo e($s['size']); ?>" class="peer sr-only" <?php echo e($ok ? '' : 'disabled'); ?>>
                                        <span class="block min-w-[3.25rem] text-center px-3 py-3 border rounded-xl text-xs font-bold <?php echo e($ok ? 'border-[#d6d6d6] hover:border-black peer-checked:bg-black peer-checked:text-white peer-checked:border-black peer-checked:shadow-md transition' : 'border-[#ececec] text-[#c4c4c4] line-through'); ?>"><?php echo e($s['size']); ?></span>
                                        <?php if($ok && $s['stock'] <= 3): ?><span class="block text-center text-[10px] text-amber-600 mt-0.5">sisa <?php echo e($s['stock']); ?></span><?php endif; ?>
                                    </label>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                            <?php if(session('error') && str_contains(session('error'), 'ukuran')): ?><span class="err"><?php echo e(session('error')); ?></span><?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="flex items-center gap-3 mb-4">
                        <span class="label !mb-0">Jumlah</span>
                        <input type="number" name="qty" id="qty" value="1" min="1" max="<?php echo e(max(1, $product->stock)); ?>" class="field !w-20 !py-2.5 text-center">
                        <span class="text-xs <?php echo e($inStock ? 'text-emerald-600' : 'text-red-600'); ?>"><?php echo e($inStock ? 'Stok tersedia' : 'Stok habis'); ?></span>
                    </div>

                    <?php if($inStock): ?>
                        <div class="space-y-2">
                            <button type="submit" class="btn">Tambah ke keranjang</button>
                            <button type="submit" formaction="<?php echo e(route('cart.buyNow', $product->id)); ?>" class="btn btn-outline">Beli sekarang</button>
                        </div>
                    <?php else: ?>
                        <span class="block btn btn-light cursor-not-allowed text-[#9a9a9a]">Stok habis</span>
                    <?php endif; ?>
                </form>

                <?php if(auth()->guard()->check()): ?>
                    <form action="<?php echo e(route('wishlist.toggle', $product->id)); ?>" method="POST" class="mt-3">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="text-xs flex items-center gap-2 hover:opacity-60">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="<?php echo e($wishlisted ? 'currentColor' : 'none'); ?>" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg>
                            <?php echo e($wishlisted ? 'Hapus dari wishlist' : 'Simpan ke wishlist'); ?>

                        </button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="mt-3 inline-block text-xs u-link hover:opacity-60">Login untuk membeli &amp; menyimpan wishlist</a>
                <?php endif; ?>
            <?php endif; ?>

            <div class="mt-6 grid grid-cols-3 gap-2 text-center text-[11px] leading-tight">
                <div class="bg-[#f6f6f6] rounded-xl p-3"><span class="block font-bold mb-0.5">Kirim dari</span>Jakarta Selatan</div>
                <div class="bg-[#f6f6f6] rounded-xl p-3"><span class="block font-bold mb-0.5">Lacak paket</span>sampai tujuan</div>
                <div class="bg-[#f6f6f6] rounded-xl p-3"><span class="block font-bold mb-0.5">Bantuan</span>WhatsApp</div>
            </div>

            
            <div class="mt-9 border border-[#e6e6e6] rounded-2xl bg-[#fafafa] p-5" id="shipBox">
                <h3 class="font-bold text-xs uppercase tracking-wide mb-1">Estimasi Pengiriman</h3>
                <p class="text-xs text-[#6b6b6b] mb-4">Dikirim dari <b class="text-black"><?php echo e(config('shipping.origin.city')); ?></b>. Pilih kota tujuan Anda.</p>
                <select id="shipCity" class="field !py-3">
                    <option value="">Pilih kota tujuan...</option>
                    <?php $__currentLoopData = $cityGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prov => $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <optgroup label="<?php echo e($prov); ?>">
                            <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ck => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($ck); ?>"><?php echo e($c['name']); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </optgroup>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <div id="shipResult" class="mt-4 text-xs"></div>
            </div>

            
            <?php if($product->description): ?>
                <div class="mt-9">
                    <h3 class="font-bold text-xs uppercase tracking-wide mb-2">Deskripsi</h3>
                    <p class="text-sm text-[#444] leading-relaxed"><?php echo e($product->description); ?></p>
                </div>
            <?php endif; ?>

            <dl class="mt-7 text-xs divide-y divide-[#f0f0f0] border-y border-[#f0f0f0]">
                <div class="flex justify-between py-2.5"><dt class="text-[#9a9a9a]">Brand</dt><dd><?php echo e($product->brand ?: '-'); ?></dd></div>
                <div class="flex justify-between py-2.5"><dt class="text-[#9a9a9a]">Kategori</dt><dd><?php echo e(\App\Support\Catalog::label($product->category)); ?><?php if($product->subcategory): ?> / <?php echo e(\App\Support\Catalog::subLabel($product->category, $product->subcategory)); ?><?php endif; ?></dd></div>
                <div class="flex justify-between py-2.5"><dt class="text-[#9a9a9a]">Berat</dt><dd><?php echo e(number_format($product->weight, 0, ',', '.')); ?> gram</dd></div>
            </dl>
        </div>
    </div>

    
    <section id="reviews" class="mt-20 pt-10 border-t border-[#ececec] max-w-4xl">
        <h2 class="sec-title text-xl md:text-2xl font-black tracking-tighter uppercase mb-8">Ulasan</h2>

        <div class="flex items-center gap-4 mb-8">
            <span class="text-4xl font-black tracking-tighter"><?php echo e($product->reviews_count > 0 ? number_format($product->reviews_avg_rating, 1) : '-'); ?></span>
            <div>
                <?php echo $__env->make('partials.stars', ['value' => $product->reviews_avg_rating], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <p class="text-xs text-[#9a9a9a] mt-1"><?php echo e($product->reviews_count); ?> ulasan</p>
            </div>
        </div>

        <?php if(auth()->guard()->check()): ?>
            <?php if(!$isAdmin): ?>
                <form action="<?php echo e(route('reviews.store', $product->id)); ?>" method="POST" class="border border-[#e6e6e6] rounded-2xl p-5 mb-10 space-y-4">
                    <?php echo csrf_field(); ?>
                    <h3 class="font-bold text-xs uppercase tracking-wide"><?php echo e($myReview ? 'Ubah ulasan Anda' : 'Tulis ulasan'); ?></h3>
                    <div>
                        <span class="label">Penilaian</span>
                        <div class="flex gap-1">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <label class="cursor-pointer">
                                    <input type="radio" name="rating" value="<?php echo e($i); ?>" class="peer sr-only" <?php echo e((int) old('rating', $myReview->rating ?? 0) === $i ? 'checked' : ''); ?>>
                                    <span class="block px-3 py-1.5 border border-[#d6d6d6] rounded-lg text-xs font-bold peer-checked:bg-black peer-checked:text-white peer-checked:border-black"><?php echo e($i); ?> &#9733;</span>
                                </label>
                            <?php endfor; ?>
                        </div>
                        <?php $__errorArgs = ['rating'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="err"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div><label class="label">Judul (opsional)</label><input type="text" name="title" value="<?php echo e(old('title', $myReview->title ?? '')); ?>" maxlength="100" class="field"></div>
                    <div>
                        <label class="label">Ulasan</label>
                        <textarea name="body" rows="3" class="field"><?php echo e(old('body', $myReview->body ?? '')); ?></textarea>
                        <?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="err"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <button type="submit" class="btn !w-auto px-8 !py-3 !text-xs">Kirim ulasan</button>
                </form>
            <?php endif; ?>
        <?php else: ?>
            <p class="text-xs text-[#6b6b6b] mb-8"><a href="<?php echo e(route('login')); ?>" class="u-link text-black">Login</a> untuk menulis ulasan.</p>
        <?php endif; ?>

        <div class="divide-y divide-[#f0f0f0]">
            <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <article class="py-5">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3"><?php echo $__env->make('partials.stars', ['value' => $r->rating], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php if($r->title): ?><span class="font-bold"><?php echo e($r->title); ?></span><?php endif; ?></div>
                        <span class="text-[11px] text-[#9a9a9a]"><?php echo e($r->created_at->format('d M Y')); ?></span>
                    </div>
                    <p class="text-sm text-[#444] mt-2 leading-relaxed"><?php echo e($r->body); ?></p>
                    <p class="text-[11px] text-[#9a9a9a] mt-2"><?php echo e($r->user->name ?? 'Pelanggan'); ?>

                        <?php if(auth()->guard()->check()): ?> <?php if($r->user_id === auth()->id()): ?>
                            &middot; <form action="<?php echo e(route('reviews.destroy', $r->id)); ?>" method="POST" class="inline" onsubmit="return confirm('Hapus ulasan?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="u-link hover:text-black">Hapus</button></form>
                        <?php endif; ?> <?php endif; ?>
                    </p>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-xs text-[#9a9a9a] py-6">Belum ada ulasan untuk produk ini.</p>
            <?php endif; ?>
        </div>
    </section>

    
    <?php if($related->count() > 0): ?>
        <section class="mt-20">
            <h2 class="sec-title text-xl md:text-2xl font-black tracking-tighter uppercase mb-8">Produk Terkait</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-x-3 gap-y-10">
                <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $__env->make('partials.product-card', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>
    <?php endif; ?>
</div>

<script>
(function () {
    var sel = document.getElementById('shipCity'), box = document.getElementById('shipResult'), qty = document.getElementById('qty');
    if (!sel) return;
    var rp = function (n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); };
    function load() {
        try { if (sel.value) localStorage.setItem('pp_city', sel.value); } catch (e) {}
        if (!sel.value) { box.innerHTML = ''; return; }
        box.innerHTML = '<span class="text-[#9a9a9a]">Menghitung...</span>';
        var q = qty ? Math.max(1, parseInt(qty.value || '1', 10)) : 1;
        fetch('<?php echo e(route('shipping.estimate')); ?>?city=' + encodeURIComponent(sel.value) + '&product_id=<?php echo e($product->id); ?>&qty=' + q)
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (d.error) { box.textContent = d.error; return; }
                var html = '<p class="mb-3 text-[#6b6b6b]">Ke <b class="text-black">' + d.city + '</b>, ' + d.province + ' &middot; zona ' + d.zone + '</p>';
                html += '<div class="space-y-2 mb-5">';
                d.options.forEach(function (o) {
                    html += '<div class="flex justify-between items-center border border-[#ececec] px-4 py-3"><div><b>' + o.label + '</b><br><span class="text-[#6b6b6b]">Tiba ' + o.eta + ' (' + o.min + '-' + o.max + ' hari kerja)</span></div><b>' + (o.cost === 0 ? 'GRATIS' : rp(o.cost)) + '</b></div>';
                });
                html += '</div><p class="font-bold uppercase tracking-wide text-[11px] mb-3">Perkiraan rute transit</p><ol class="relative border-l border-[#d6d6d6] ml-1.5 space-y-3">';
                d.route.forEach(function (s, i) {
                    var last = i === d.route.length - 1;
                    html += '<li class="pl-5 relative"><span class="absolute -left-[5px] top-1 w-2.5 h-2.5 rounded-full ' + (i === 0 || last ? 'bg-black' : 'bg-white border border-black') + '"></span>' + s + '</li>';
                });
                html += '</ol>';
                if (d.free_min > 0) html += '<p class="mt-4 text-[#9a9a9a]">Gratis ongkir Reguler untuk belanja ' + rp(d.free_min) + ' ke atas. Estimasi bersifat perkiraan.</p>';
                box.innerHTML = html;
            })
            .catch(function () { box.textContent = 'Gagal memuat estimasi. Coba lagi.'; });
    }
    sel.addEventListener('change', load);
    if (qty) qty.addEventListener('change', function () { if (sel.value) load(); });
    try { var saved = localStorage.getItem('pp_city'); if (saved && sel.querySelector('option[value="' + saved + '"]')) { sel.value = saved; load(); } } catch (e) {}
})();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\poser\resources\views/products/show.blade.php ENDPATH**/ ?>