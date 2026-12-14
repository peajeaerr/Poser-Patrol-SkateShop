<?php $__env->startSection('title', 'RAKIT SKATEBOARD | POSER PATROL'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-[#f5f5f5] pb-24">
    
    <section class="relative bg-black text-white overflow-hidden rounded-b-[2rem]">
        <img src="<?php echo e(\App\Support\SiteImage::url('skate', 1600)); ?>" alt="" class="absolute inset-0 w-full h-full object-cover opacity-45">
        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-black/20"></div>
        <div class="relative px-4 md:px-6 py-12 md:py-16">
            <nav class="text-[11px] opacity-80 mb-3"><a href="<?php echo e(route('products.index')); ?>" class="hover:underline">Home</a> &nbsp;/&nbsp; <a href="<?php echo e(route('products.index', ['category' => 'skateboards'])); ?>" class="hover:underline">Skateboards</a> &nbsp;/&nbsp; Rakit sendiri</nav>
            <h1 class="text-4xl md:text-6xl font-black tracking-tighter uppercase leading-none">Rakit Skateboard</h1>
            <p class="mt-4 max-w-2xl text-sm md:text-base text-white/85">Pilih sendiri deck, trucks, wheels, bearings, griptape, dan hardware sesuai gaya main Anda. Setelah semua dipilih, seluruh bagian masuk keranjang sekaligus dan bisa langsung di-checkout.</p>
            <p class="mt-3 max-w-2xl text-xs text-white/65">Tips: lebar trucks sebaiknya mendekati lebar deck. Deck 8 inci cocok dengan trucks 8 inci.</p>
        </div>
    </section>

    <div class="px-4 md:px-6 mt-8 grid lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2">
            <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4">
                <?php $__currentLoopData = $parts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $def): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-white border border-[#ececec] rounded-2xl overflow-hidden flex flex-col transition hover:border-black hover:shadow-lg" data-card="<?php echo e($key); ?>">
                        <div class="relative p-5 flex-1 flex flex-col items-center text-center">
                            <span class="absolute top-3 right-3 text-[10px] font-bold uppercase px-2.5 py-1 rounded-full <?php echo e($def['required'] ? 'bg-black text-white' : 'bg-[#efefef] text-[#6b6b6b]'); ?>"><?php echo e($def['required'] ? 'Wajib' : 'Opsional'); ?></span>
                            <span class="absolute top-3 left-3 text-[11px] font-bold text-[#b0b0b0]"><?php echo e($loop->iteration); ?></span>

                            <div class="w-28 h-28 mt-4 text-black" data-empty><?php echo $__env->make('builder._icon', ['part' => $key], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
                            <div class="hidden w-28 h-28 mt-4 bg-[#f4f4f4] rounded-xl overflow-hidden" data-photo><img src="" alt="" class="w-full h-full object-cover"></div>

                            <h3 class="mt-4 font-black uppercase tracking-tight"><?php echo e($def['label']); ?></h3>
                            <div class="hidden mt-1" data-selected>
                                <p class="text-xs font-bold leading-snug" data-sel-name></p>
                                <p class="text-[11px] text-[#6b6b6b]" data-sel-meta></p>
                            </div>
                            <p class="mt-1 text-[11px] text-[#9a9a9a]" data-hint>Belum dipilih</p>
                        </div>
                        <button type="button" data-open="<?php echo e($key); ?>" class="w-full border-t border-[#ececec] py-3 text-xs font-extrabold uppercase tracking-wide hover:bg-black hover:text-white transition flex items-center justify-center gap-2">
                            <span data-btn-label>Pilih <?php echo e($def['label']); ?></span><span class="text-base leading-none">+</span>
                        </button>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        
        <aside class="lg:sticky lg:top-40 h-fit">
            <div class="bg-white border border-[#ececec] rounded-2xl p-6">
                <div class="flex items-baseline justify-between mb-1">
                    <h2 class="font-black uppercase tracking-tight">Rakitan Anda</h2>
                    <span class="text-xs text-[#9a9a9a]" id="progressText">0/6</span>
                </div>
                <div class="h-1.5 bg-[#ececec] rounded-full overflow-hidden mb-5"><div id="progressBar" class="h-full bg-black transition-all" style="width:0%"></div></div>

                <ul id="summaryList" class="divide-y divide-[#f0f0f0] text-xs mb-5"></ul>

                <div class="flex justify-between items-baseline border-t border-black pt-4 mb-5">
                    <span class="font-bold">Total</span><span id="totalPrice" class="text-xl font-black tracking-tighter">Rp 0</span>
                </div>

                <button type="button" id="addAll" class="btn" disabled>Tambah semua ke keranjang</button>
                <p id="addHint" class="text-[11px] text-[#9a9a9a] text-center mt-3">Lengkapi semua bagian wajib untuk melanjutkan.</p>
                <button type="button" id="resetBuild" class="block mx-auto mt-3 text-[11px] u-link text-[#9a9a9a] hover:text-black">Kosongkan rakitan</button>
            </div>
        </aside>
    </div>
</div>


<div id="picker" class="hidden fixed inset-0 z-[90]">
    <div class="absolute inset-0 bg-black/55" data-close></div>
    <div class="absolute right-0 top-0 bottom-0 w-full md:w-[860px] max-w-full bg-white overflow-y-auto shadow-2xl">
        <div class="sticky top-0 z-10 bg-white border-b border-[#ececec] px-5 py-4 flex items-center justify-between">
            <h2 class="text-lg md:text-xl font-black tracking-tighter uppercase" id="pickerTitle">Pilih</h2>
            <button type="button" data-close class="w-9 h-9 rounded-full hover:bg-[#f0f0f0] text-xl leading-none" aria-label="Tutup">&times;</button>
        </div>
        <div class="p-5">
            <input type="search" id="pickerSearch" placeholder="Cari produk..." class="field !py-2.5 mb-4">
            <div id="pickerBrands" class="flex gap-2 overflow-x-auto hide-scrollbar pb-3 mb-4"></div>
            <div id="pickerGrid" class="grid grid-cols-2 md:grid-cols-3 gap-3"></div>
        </div>
    </div>
</div>

<form id="buildForm" action="<?php echo e(route('builder.add')); ?>" method="POST" class="hidden"><?php echo csrf_field(); ?></form>

<script>
    window.BUILD = {
        partsUrl: <?php echo json_encode(route('builder.parts', ['part' => '__PART__']), 512) ?>,
        loginUrl: <?php echo json_encode(route('builder.login'), 15, 512) ?>,
        auth: <?php echo json_encode(auth()->check(), 15, 512) ?>,
        userId: <?php echo json_encode(auth()->id(), 15, 512) ?>,
        parts: <?php echo json_encode(collect($parts)->map(fn ($d) => ['label' => $d['label'], 'required' => $d['required']]), 512) ?>,
    };
</script>

<script>
(function () {
    var CFG = window.BUILD, KEY = 'pp_build_v1_' + (CFG.userId || 'guest');
    var order = Object.keys(CFG.parts), required = order.filter(function (k) { return CFG.parts[k].required; });
    var state = {}, current = null, brand = '', timer = null;
    try { state = JSON.parse(localStorage.getItem(KEY) || '{}') || {}; } catch (e) { state = {}; }

    var rp = function (n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); };
    var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]; }); };
    var $ = function (sel, root) { return (root || document).querySelector(sel); };
    function save() { try { localStorage.setItem(KEY, JSON.stringify(state)); } catch (e) {} }

    function render() {
        var total = 0, done = 0, list = '';
        order.forEach(function (k) {
            var card = $('[data-card="' + k + '"]'), sel = state[k];
            var empty = $('[data-empty]', card), photo = $('[data-photo]', card), box = $('[data-selected]', card), hint = $('[data-hint]', card), label = $('[data-btn-label]', card);
            if (sel) {
                total += sel.price;
                if (CFG.parts[k].required) done++;
                empty.classList.add('hidden');
                photo.classList.remove('hidden');
                var img = $('img', photo);
                if (sel.image) { img.src = sel.image; img.classList.remove('hidden'); } else { img.classList.add('hidden'); }
                box.classList.remove('hidden'); hint.classList.add('hidden');
                $('[data-sel-name]', card).textContent = sel.name;
                $('[data-sel-meta]', card).textContent = (sel.size ? 'Ukuran ' + sel.size + ' \u00b7 ' : '') + rp(sel.price);
                label.textContent = 'Ganti ' + CFG.parts[k].label;
                list += '<li class="py-2.5 flex gap-3 items-start"><div class="flex-1 min-w-0"><span class="block text-[10px] uppercase font-bold text-[#9a9a9a]">' + esc(CFG.parts[k].label) + '</span><span class="block font-bold leading-snug">' + esc(sel.name) + '</span>' +
                    (sel.size ? '<span class="text-[#6b6b6b]">Ukuran ' + esc(sel.size) + '</span>' : '') + '</div><div class="text-right shrink-0"><span class="block font-bold">' + rp(sel.price) + '</span><button type="button" data-remove="' + k + '" class="text-[10px] u-link text-[#9a9a9a] hover:text-black">Hapus</button></div></li>';
            } else {
                empty.classList.remove('hidden'); photo.classList.add('hidden');
                box.classList.add('hidden'); hint.classList.remove('hidden');
                label.textContent = 'Pilih ' + CFG.parts[k].label;
            }
        });
        $('#summaryList').innerHTML = list || '<li class="py-4 text-[#9a9a9a]">Belum ada bagian yang dipilih.</li>';
        $('#totalPrice').textContent = rp(total);
        $('#progressText').textContent = done + '/' + required.length;
        $('#progressBar').style.width = Math.round(done / required.length * 100) + '%';
        var ready = done === required.length;
        $('#addAll').disabled = !ready;
        $('#addAll').style.opacity = ready ? '1' : '.45';
        $('#addAll').style.cursor = ready ? 'pointer' : 'not-allowed';
        $('#addHint').textContent = ready
            ? (CFG.auth ? 'Semua bagian wajib sudah dipilih.' : 'Anda perlu login untuk menambahkan ke keranjang. Pilihan Anda tersimpan.')
            : 'Lengkapi semua bagian wajib untuk melanjutkan.';
    }

    // ---------- pemilih ----------
    function openPicker(part) {
        current = part; brand = '';
        $('#pickerTitle').textContent = 'Pilih ' + CFG.parts[part].label;
        $('#pickerSearch').value = '';
        $('#picker').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        load();
    }
    function closePicker() { $('#picker').classList.add('hidden'); document.body.style.overflow = ''; }

    function load() {
        var url = CFG.partsUrl.replace('__PART__', current) + '?brand=' + encodeURIComponent(brand) + '&q=' + encodeURIComponent($('#pickerSearch').value);
        $('#pickerGrid').innerHTML = '<p class="col-span-full text-xs text-[#9a9a9a] py-10 text-center">Memuat...</p>';
        fetch(url, { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (d) { renderBrands(d.brands); renderProducts(d.products); })
            .catch(function () { $('#pickerGrid').innerHTML = '<p class="col-span-full text-xs text-red-600 py-10 text-center">Gagal memuat produk.</p>'; });
    }

    function renderBrands(brands) {
        var h = '<button type="button" data-brand="" class="shrink-0 px-4 py-2 text-xs font-bold rounded-full border ' + (brand === '' ? 'bg-black text-white border-black' : 'border-[#e0e0e0] hover:border-black') + '">Semua</button>';
        brands.forEach(function (b) {
            h += '<button type="button" data-brand="' + esc(b.name) + '" class="shrink-0 px-4 py-2 text-xs font-bold rounded-full border ' + (brand === b.name ? 'bg-black text-white border-black' : 'border-[#e0e0e0] hover:border-black') + '">' + esc(b.name) + ' <span class="opacity-60">' + b.count + '</span></button>';
        });
        $('#pickerBrands').innerHTML = h;
    }

    var shown = {};
    function renderProducts(products) {
        shown = {};
        if (!products.length) {
            $('#pickerGrid').innerHTML = '<p class="col-span-full text-sm text-[#6b6b6b] py-16 text-center">Belum ada produk untuk pilihan ini.</p>';
            return;
        }
        var h = '';
        products.forEach(function (p) {
            shown[p.id] = p;
            var sizes = '';
            if (p.sizes.length) {
                sizes = '<div class="flex flex-wrap gap-1 mt-2" data-sizes="' + p.id + '">';
                p.sizes.forEach(function (s) {
                    var ok = s.stock > 0;
                    sizes += '<button type="button" ' + (ok ? '' : 'disabled') + ' data-size="' + esc(s.size) + '" class="px-2 py-1 text-[11px] font-bold rounded-md border ' + (ok ? 'border-[#d6d6d6] hover:border-black' : 'border-[#ececec] text-[#c4c4c4] line-through') + '">' + esc(s.size) + '</button>';
                });
                sizes += '</div>';
            }
            var isSel = state[current] && state[current].id === p.id;
            h += '<div class="border rounded-xl overflow-hidden bg-white flex flex-col ' + (isSel ? 'border-black ring-2 ring-black' : 'border-[#ececec]') + '" data-product="' + p.id + '">' +
                '<div class="aspect-square bg-[#f4f4f4]">' + (p.image ? '<img src="' + esc(p.image) + '" alt="" loading="lazy" class="w-full h-full object-cover">' : '') + '</div>' +
                '<div class="p-3 text-xs flex-1 flex flex-col"><span class="text-[10px] uppercase text-[#9a9a9a]">' + esc(p.brand || '') + '</span>' +
                '<span class="font-bold leading-snug">' + esc(p.name) + '</span>' +
                '<span class="mt-1"><b>' + rp(p.price) + '</b>' + (p.compare ? ' <s class="text-[#9a9a9a]">' + rp(p.compare) + '</s>' : '') + '</span>' + sizes +
                '<button type="button" data-choose="' + p.id + '" class="mt-3 w-full bg-black text-white rounded-lg py-2 font-bold uppercase text-[11px] hover:bg-[#2b2b2b] transition">' + (isSel ? 'Terpilih' : 'Pilih') + '</button></div></div>';
        });
        $('#pickerGrid').innerHTML = h;
    }

    function choose(id) {
        var p = shown[id]; if (!p) return;
        var size = null;
        if (p.sizes.length) {
            var on = $('[data-sizes="' + id + '"] .bg-black');
            if (!on) { alert('Pilih ukuran terlebih dahulu.'); return; }
            size = on.getAttribute('data-size');
        }
        state[current] = { id: p.id, name: p.name, brand: p.brand, price: p.price, image: p.image, size: size };
        save(); render(); closePicker();
    }

    // ---------- event ----------
    document.addEventListener('click', function (e) {
        var t;
        if ((t = e.target.closest('[data-open]'))) { openPicker(t.getAttribute('data-open')); return; }
        if (e.target.closest('[data-close]')) { closePicker(); return; }
        if ((t = e.target.closest('[data-remove]'))) { delete state[t.getAttribute('data-remove')]; save(); render(); return; }
        if ((t = e.target.closest('[data-brand]')) && $('#picker').contains(t)) { brand = t.getAttribute('data-brand'); load(); return; }
        if ((t = e.target.closest('[data-size]')) && $('#picker').contains(t)) {
            var wrap = t.parentNode;
            wrap.querySelectorAll('button').forEach(function (b) { b.classList.remove('bg-black', 'text-white', 'border-black'); });
            t.classList.add('bg-black', 'text-white', 'border-black');
            return;
        }
        if ((t = e.target.closest('[data-choose]'))) { choose(parseInt(t.getAttribute('data-choose'), 10)); return; }
        if (e.target.closest('#resetBuild')) { if (confirm('Kosongkan semua pilihan?')) { state = {}; save(); render(); } return; }
        if (e.target.closest('#addAll')) { submitAll(); }
    });
    $('#pickerSearch').addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(load, 300); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closePicker(); });

    function submitAll() {
        if (!CFG.auth) { save(); window.location.href = CFG.loginUrl; return; }
        var form = $('#buildForm');
        form.querySelectorAll('input[data-gen]').forEach(function (i) { i.remove(); });
        order.forEach(function (k) {
            if (!state[k]) return;
            [['product_id', state[k].id], ['size', state[k].size || '']].forEach(function (f) {
                var i = document.createElement('input');
                i.type = 'hidden'; i.setAttribute('data-gen', '1');
                i.name = 'items[' + k + '][' + f[0] + ']'; i.value = f[1];
                form.appendChild(i);
            });
        });
        form.submit();
    }

    render();
})();
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\poser\resources\views/builder/index.blade.php ENDPATH**/ ?>