<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Poser Patrol Skateshop | Skateboard, Sepatu, Pakaian & Aksesori'); ?></title>
    <meta name="description" content="Poser Patrol Skateshop, Jakarta Selatan. Deck, trucks, wheels, sepatu skate, pakaian, dan perlengkapan pelindung. Dikirim ke seluruh Indonesia.">
    <meta property="og:title" content="Poser Patrol Skateshop">
    <meta property="og:image" content="<?php echo e(\App\Support\SiteImage::url('hero', 1200)); ?>">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' fill='black'/%3E%3Ctext x='32' y='43' font-size='30' font-family='Arial' font-weight='900' fill='white' text-anchor='middle'%3EPP%3C/text%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@700;800;900&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root { --accent:#111; }
        html { scroll-behavior:smooth; }
        body { font-family:'Inter',"Helvetica Neue",Helvetica,Arial,sans-serif; letter-spacing:-0.005em; -webkit-font-smoothing:antialiased; }
        h1, h2 { font-family:'Archivo','Inter',"Helvetica Neue",Arial,sans-serif; }
        input, textarea, select { text-transform:none; font-weight:500; }
        ::selection { background:#000; color:#fff; }

        .field { display:block; width:100%; background:#f3f3f3; padding:.85rem 1rem; outline:none; border:1.5px solid transparent; border-radius:12px; transition:border-color .15s, background .15s, box-shadow .15s; }
        .field:focus { border-color:#000; background:#fff; box-shadow:0 0 0 4px rgba(0,0,0,.08); }
        .btn { display:block; width:100%; background:#000; color:#fff; text-align:center; padding:1rem; text-transform:uppercase; font-weight:800; letter-spacing:.03em; border-radius:12px; transition:background .2s, color .2s, transform .1s, box-shadow .2s; }
        .btn:hover { background:#2b2b2b; color:#fff; box-shadow:0 8px 20px rgba(0,0,0,.18); }
        .btn:active { transform:translateY(1px); }
        .btn-light { background:#efefef; color:#000; }
        .btn-light:hover { background:#e2e2e2; color:#000; box-shadow:none; }
        .btn-outline { background:#fff; color:#000; border:1.5px solid #000; }
        .btn-outline:hover { background:#000; color:#fff; box-shadow:none; }
        .label { display:block; font-size:11px; color:#8a8a8a; margin-bottom:.4rem; font-weight:600; }
        .err { display:block; font-size:11px; margin-top:.35rem; color:#c00; text-transform:none; }
        .tbl th { text-align:left; font-size:11px; color:#9a9a9a; padding:.6rem .75rem .6rem 0; font-weight:700; }
        .tbl td { padding:.9rem .75rem .9rem 0; border-top:1px solid #eee; vertical-align:top; }
        .card { border:1px solid #ececec; background:#fff; border-radius:16px; box-shadow:0 1px 2px rgba(0,0,0,.03); }
        .u-link { text-decoration:underline; text-underline-offset:3px; }
        .hide-scrollbar::-webkit-scrollbar { display:none; }
        details > summary { list-style:none; cursor:pointer; }
        details > summary::-webkit-details-marker { display:none; }

        /* sudut membulat konsisten untuk kotak yang sudah ada */
        [class*="border-[#e0e0e0]"], [class*="border-[#e6e6e6]"], [class*="border-[#ececec]"][class*="p-"] { border-radius:14px; }
        [class*="aspect-square"] { border-radius:14px; }

        /* navigasi */
        .nav-link { position:relative; display:flex; align-items:center; margin:.45rem 0; padding:0 .9rem; border-radius:10px; transition:background .2s, transform .1s, color .2s; }
        .nav-link:hover { background:#f0f0f0; }
        .nav-link.active { background:#000; color:#fff; font-weight:700; }
        .nav-link:active { transform:translateY(1px) scale(.98); }
        .mega-link { display:flex; justify-content:space-between; align-items:center; padding:.5rem .7rem; margin:0 -.7rem; border-radius:10px; transition:background .15s, padding-left .15s; }
        .mega-link:hover { background:#f3f3f3; padding-left:1rem; }
        .mega-link span { opacity:0; transform:translateX(-4px); transition:all .15s; }
        .mega-link:hover span { opacity:1; transform:none; }
        .mega-link.on { background:#000; color:#fff; font-weight:700; }

        .promo-item { transition:opacity .6s ease; }
        .stars { position:relative; display:inline-block; line-height:1; letter-spacing:1px; color:#d6d6d6; }
        .stars > span { position:absolute; left:0; top:0; overflow:hidden; white-space:nowrap; color:#000; }

        /* efek & dekorasi */
        .sec-title { position:relative; display:inline-block; }
        .sec-title::after { content:""; position:absolute; left:0; bottom:-8px; width:40px; height:3px; background:#000; border-radius:2px; }
        .hazard { height:0; }
        .reveal { opacity:0; transform:translateY(22px); transition:opacity .7s ease, transform .7s ease; }
        .reveal.in { opacity:1; transform:none; }
        .fade-up { animation:fadeUp .9s ease both; }
        .d1 { animation-delay:.12s; } .d2 { animation-delay:.24s; } .d3 { animation-delay:.36s; }
        @keyframes fadeUp { from { opacity:0; transform:translateY(24px); } to { opacity:1; transform:none; } }
        .marquee { display:flex; width:max-content; animation:marquee 32s linear infinite; }
        .marquee:hover { animation-play-state:paused; }
        @keyframes marquee { to { transform:translateX(-50%); } }
        .lift { transition:transform .25s ease, box-shadow .25s ease; }
        .lift:hover { transform:translateY(-4px); box-shadow:0 14px 30px rgba(0,0,0,.12); }
        @media (prefers-reduced-motion: reduce) { .marquee, .fade-up { animation:none; } .reveal { opacity:1; transform:none; transition:none; } }
    </style>
    <noscript><style>.reveal { opacity:1; transform:none; }</style></noscript>
</head>
<body class="bg-white text-black min-h-screen flex flex-col text-[13px] md:text-sm font-medium leading-snug">

    
    <div class="bg-black text-white font-semibold text-[11px] md:text-xs h-9 relative overflow-hidden">
        <?php $__currentLoopData = config('site.announcements', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $text): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <p class="promo-item absolute inset-0 flex items-center justify-center px-4 text-center <?php echo e($i === 0 ? 'opacity-100' : 'opacity-0'); ?>"><?php echo e($text); ?></p>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="border-b border-[#ececec] text-[11px] md:text-xs">
        <div class="flex items-center justify-between px-4 md:px-6 h-9">
            <div class="flex items-center gap-4">
                <a href="tel:<?php echo e(config('site.phone')); ?>" class="flex items-center gap-1.5 font-bold hover:opacity-60">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>
                    <?php echo e(config('site.phone_display')); ?>

                </a>
                <a href="https://wa.me/<?php echo e(config('site.whatsapp')); ?>" target="_blank" rel="noopener" class="hidden sm:inline hover:opacity-60">WhatsApp</a>
            </div>
            <div class="flex items-center gap-4 md:gap-6">
                <a href="<?php echo e(route('support')); ?>" class="hover:opacity-60">Support</a>
                <a href="<?php echo e(route('track')); ?>" class="hover:opacity-60">Lacak Pesanan</a>
                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->role === 'admin'): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="font-bold hover:opacity-60">Admin</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('account.profile')); ?>" class="font-bold hover:opacity-60">Akun Saya</a>
                        <a href="<?php echo e(route('orders.index')); ?>" class="hidden sm:inline hover:opacity-60">Pesanan</a>
                    <?php endif; ?>
                    <form action="<?php echo e(route('logout')); ?>" method="POST" class="inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="hover:opacity-60">Logout</button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="hover:opacity-60">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    <div id="siteHeader" class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-[#ececec] transition-shadow">
        <div class="flex items-center gap-4 md:gap-8 px-4 md:px-6 h-14 md:h-16">
            <button type="button" id="menuBtn" class="md:hidden -ml-1 p-1" aria-label="Menu">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
            </button>

            <a href="<?php echo e(route('products.index')); ?>" class="flex items-center gap-1.5 text-lg md:text-xl font-black tracking-tighter uppercase whitespace-nowrap"><span class="bg-black text-white px-2 py-0.5 rounded-md">Poser</span><span>Patrol</span></a>

            <form action="<?php echo e(route('products.index')); ?>" method="GET" class="hidden md:flex flex-1 max-w-xl mx-auto">
                <input type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari deck, sepatu, brand..." class="field !py-2.5 !pr-12 !rounded-full">
                <button type="submit" class="-ml-10 px-3" aria-label="Cari">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                </button>
            </form>

            <div class="flex items-center gap-4 md:gap-5 ml-auto md:ml-0">
                <a href="<?php echo e(auth()->check() ? route('wishlist.index') : route('login')); ?>" class="relative p-1 hover:opacity-60" aria-label="Wishlist">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg>
                    <?php if(\App\Support\Wish::count() > 0): ?><span class="absolute -top-1 -right-2 text-[10px] bg-black text-white px-1 min-w-[16px] text-center"><?php echo e(\App\Support\Wish::count()); ?></span><?php endif; ?>
                </a>
                <?php $cartCount = collect(session('cart', []))->sum(fn ($i) => is_array($i) ? ($i['quantity'] ?? 1) : 1); ?>
                <a href="<?php echo e(route('cart.index')); ?>" class="relative p-1 hover:opacity-60" aria-label="Keranjang">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4zM3 6h18M16 10a4 4 0 0 1-8 0"/></svg>
                    <?php if($cartCount > 0): ?><span class="absolute -top-1 -right-2 text-[10px] bg-black text-white px-1 min-w-[16px] text-center"><?php echo e($cartCount); ?></span><?php endif; ?>
                </a>
            </div>
        </div>

        
        <?php
            $navCat  = request('category') ?: ((isset($product) && $product instanceof \App\Models\Product) ? $product->category : null);
            $navSub  = request('subcategory') ?: ((isset($product) && $product instanceof \App\Models\Product) ? $product->subcategory : null);
            $isSale  = request()->boolean('sale');
            $isNew   = request()->boolean('new');
            $megaImg = ['skateboards' => 'skate', 'clothing' => 'apparel', 'shoes' => 'hero', 'accessories' => 'shop', 'protective' => 'auth'];
        ?>
        <nav class="hidden md:block border-t border-[#f0f0f0] bg-white relative">
            <ul class="flex items-stretch gap-1 px-5 h-12 text-[13px] font-bold uppercase tracking-wide">
                <li class="flex"><a href="<?php echo e(route('products.index', ['sale' => 1])); ?>" class="nav-link sale <?php echo e($isSale ? 'active' : ''); ?>">Sale</a></li>
                <li class="flex"><a href="<?php echo e(route('brands')); ?>" class="nav-link <?php echo e(request()->routeIs('brands') ? 'active' : ''); ?>">Brands</a></li>
                <?php $__currentLoopData = config('catalog.tree', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ckey => $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="group flex">
                        <a href="<?php echo e(route('products.index', ['category' => $ckey])); ?>" class="nav-link <?php echo e($navCat === $ckey && !$isSale && !$isNew ? 'active' : ''); ?>"><?php echo e($cat['label']); ?></a>
                        <div class="hidden group-hover:block absolute left-0 right-0 top-full bg-white border-y border-[#ececec] shadow-2xl z-50">
                            <div class="px-6 py-8 grid grid-cols-12 gap-10 normal-case font-medium text-[13px]">
                                <div class="col-span-8">
                                    <p class="text-[11px] uppercase font-bold text-[#9a9a9a] mb-3 tracking-wide"><?php echo e($cat['label']); ?></p>
                                    <div class="grid grid-cols-3 gap-x-8">
                                        <?php $__currentLoopData = $cat['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skey => $slabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <a href="<?php echo e(route('products.index', ['category' => $ckey, 'subcategory' => $skey])); ?>" class="mega-link <?php echo e(($navCat === $ckey && $navSub === $skey) ? 'on' : ''); ?>"><?php echo e($slabel); ?> <span>&rarr;</span></a>
                                            <?php if($ckey === 'skateboards' && $skey === 'completes'): ?>
                                                <a href="<?php echo e(route('builder')); ?>" class="mega-link <?php echo e(request()->routeIs('builder') ? 'on' : ''); ?>">Build Your Own <span>&rarr;</span></a>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                                <a href="<?php echo e(route('products.index', ['category' => $ckey])); ?>" class="col-span-4 relative block h-48 overflow-hidden bg-black group/img">
                                    <img src="<?php echo e(\App\Support\SiteImage::url($megaImg[$ckey] ?? 'hero', 700)); ?>" alt="" loading="lazy" class="absolute inset-0 w-full h-full object-cover opacity-80 group-hover/img:scale-105 transition-transform duration-700">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                                    <div class="absolute bottom-4 left-4 text-white">
                                        <p class="text-lg font-black tracking-tighter uppercase leading-none"><?php echo e($cat['label']); ?></p>
                                        <p class="text-[11px] mt-1 opacity-90">Lihat semua &rarr;</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <li class="flex"><a href="<?php echo e(route('products.index', ['new' => 1])); ?>" class="nav-link <?php echo e($isNew ? 'active' : ''); ?>">New Arrivals</a></li>
                <li class="flex"><a href="<?php echo e(route('shops.index')); ?>" class="nav-link <?php echo e(request()->routeIs('shops.*') ? 'active' : ''); ?>">Lokasi Toko</a></li>
            </ul>
        </nav>

        
        <div id="mobileMenu" class="hidden md:hidden border-t border-[#ececec] max-h-[75vh] overflow-y-auto bg-white">
            <form action="<?php echo e(route('products.index')); ?>" method="GET" class="p-4">
                <input type="search" name="q" placeholder="Cari produk..." class="field">
            </form>
            <ul class="px-4 pb-6 text-sm font-bold uppercase">
                <li class="border-t border-[#f0f0f0]"><a href="<?php echo e(route('products.index', ['sale' => 1])); ?>" class="block py-3">Sale</a></li>
                <li class="border-t border-[#f0f0f0]"><a href="<?php echo e(route('brands')); ?>" class="block py-3">Brands</a></li>
                <?php $__currentLoopData = config('catalog.tree', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ckey => $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="border-t border-[#f0f0f0]">
                        <details>
                            <summary class="py-3 flex justify-between <?php echo e($navCat === $ckey ? 'border-l-4 border-black pl-3 -ml-1' : ''); ?>"><?php echo e($cat['label']); ?> <span class="text-[#9a9a9a]">+</span></summary>
                            <div class="pb-3 pl-3 normal-case font-medium space-y-2">
                                <a href="<?php echo e(route('products.index', ['category' => $ckey])); ?>" class="block font-bold">Semua <?php echo e($cat['label']); ?></a>
                                <?php $__currentLoopData = $cat['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skey => $slabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a href="<?php echo e(route('products.index', ['category' => $ckey, 'subcategory' => $skey])); ?>" class="block text-[#555]"><?php echo e($slabel); ?></a>
                                    <?php if($ckey === 'skateboards' && $skey === 'completes'): ?>
                                        <a href="<?php echo e(route('builder')); ?>" class="block text-[#555]">Build Your Own</a>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </details>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <li class="border-t border-[#f0f0f0]"><a href="<?php echo e(route('products.index', ['new' => 1])); ?>" class="block py-3">New Arrivals</a></li>
                <li class="border-t border-[#f0f0f0]"><a href="<?php echo e(route('shops.index')); ?>" class="block py-3">Lokasi Toko</a></li>
                <?php if(auth()->guard()->check()): ?>
                    <li class="border-t border-[#f0f0f0]"><a href="<?php echo e(route('account.profile')); ?>" class="block py-3">Akun Saya</a></li>
                <?php endif; ?>
                <li class="border-t border-[#f0f0f0]"><a href="<?php echo e(route('support')); ?>" class="block py-3">Support</a></li>
            </ul>
        </div>
    </div>

    
    <?php if(session('success') || session('error')): ?>
        <div class="px-4 md:px-6 py-3 text-xs tracking-wide <?php echo e(session('error') ? 'bg-black text-white' : 'bg-[#f2f2f2]'); ?>">
            <?php echo e(session('success') ?? session('error')); ?>

        </div>
    <?php endif; ?>

    <main class="flex-grow">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    
    <footer class="mt-24">
        
        <section class="relative bg-black text-white overflow-hidden">
            <img src="<?php echo e(\App\Support\SiteImage::url('shop', 1600)); ?>" alt="" loading="lazy" class="absolute inset-0 w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/65 to-black/40"></div>
            <div class="relative px-4 md:px-6 py-14 md:py-20 grid md:grid-cols-2 gap-8 items-center">
                <div>
                    <h2 class="text-3xl md:text-5xl font-black tracking-tighter uppercase leading-none">Join the Patrol</h2>
                    <p class="mt-3 text-sm md:text-base max-w-md text-white/80">Dapatkan info produk baru, restock, dan promo langsung ke email Anda.</p>
                </div>
                <div>
                    <form action="<?php echo e(route('mailing.subscribe')); ?>" method="POST" class="flex gap-2 max-w-lg">
                        <?php echo csrf_field(); ?>
                        <input type="email" name="email" required placeholder="Alamat email Anda" class="field !bg-white !py-4 !text-black">
                        <button type="submit" class="bg-white text-black px-7 rounded-xl font-extrabold uppercase text-xs tracking-wide hover:bg-black hover:text-white border border-white transition">Daftar</button>
                    </form>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="err !text-white"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
        </section>

        <div class="bg-black text-white">
            
            <div class="px-4 md:px-6 py-10 grid md:grid-cols-3 gap-6 border-b border-white/10">
                <?php $__currentLoopData = [
                    ['Dikirim dari Jakarta Selatan', 'Ke seluruh Indonesia dengan estimasi ongkir dan waktu tiba yang jelas.', 'M3 7h11v9H3zM14 10h4l3 3v3h-7zM7 19a2 2 0 1 0 0-.01M17 19a2 2 0 1 0 0-.01'],
                    ['Lacak Pesanan', 'Pantau posisi paket dan titik transit dari akun atau halaman Lacak Pesanan.', 'M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11zM12 12a2 2 0 1 0 0-.01'],
                    ['Bantuan Cepat', 'Tanya ukuran atau stok lewat telepon & WhatsApp ' . config('site.phone_display') . '.', 'M21 12a8 8 0 0 1-11.6 7.1L3 21l1.9-6.4A8 8 0 1 1 21 12z'],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$h, $t, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex gap-4">
                        <span class="shrink-0 w-11 h-11 rounded-full bg-white/10 text-white flex items-center justify-center">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="<?php echo e($icon); ?>"/></svg>
                        </span>
                        <div><h3 class="font-bold uppercase text-xs tracking-wide mb-1"><?php echo e($h); ?></h3><p class="text-white/60 text-xs leading-relaxed"><?php echo e($t); ?></p></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="px-4 md:px-6 py-14 grid grid-cols-2 md:grid-cols-12 gap-x-6 gap-y-12 text-xs">
                <div class="col-span-2 md:col-span-4">
                    <a href="<?php echo e(route('products.index')); ?>" class="inline-flex items-center gap-1.5 text-xl font-black tracking-tighter uppercase"><span class="bg-white text-black px-2 py-0.5 rounded-md">Poser</span><span>Patrol</span></a>
                    <p class="mt-4 text-white/60 max-w-xs leading-relaxed">Toko skateboard di Jakarta Selatan. Deck, trucks, wheels, sepatu, pakaian, dan perlengkapan pelindung.</p>
                    <ul class="mt-5 flex flex-wrap gap-2 font-bold">
                        <li><a href="<?php echo e(config('site.social.instagram')); ?>" target="_blank" rel="noopener" class="inline-block border border-white/25 rounded-full px-4 py-2 hover:bg-white hover:text-black hover:border-white transition">Instagram</a></li>
                        <li><a href="<?php echo e(config('site.social.tiktok')); ?>" target="_blank" rel="noopener" class="inline-block border border-white/25 rounded-full px-4 py-2 hover:bg-white hover:text-black hover:border-white transition">TikTok</a></li>
                        <li><a href="<?php echo e(config('site.social.youtube')); ?>" target="_blank" rel="noopener" class="inline-block border border-white/25 rounded-full px-4 py-2 hover:bg-white hover:text-black hover:border-white transition">YouTube</a></li>
                    </ul>
                    <p class="mt-3 text-white/50">&#64;<?php echo e(config('site.social.handle')); ?></p>
                </div>

                <div class="md:col-span-2">
                    <h6 class="text-white/45 uppercase font-bold mb-4 tracking-wide">Support</h6>
                    <ul class="space-y-2.5 text-white/75">
                        <li><a href="<?php echo e(route('support')); ?>#pengiriman" class="hover:text-white">Pengiriman &amp; Ongkir</a></li>
                        <li><a href="<?php echo e(route('support')); ?>#pembayaran" class="hover:text-white">Cara Pembayaran</a></li>
                        <li><a href="<?php echo e(route('support')); ?>#retur" class="hover:text-white">Retur &amp; Tukar</a></li>
                        <li><a href="<?php echo e(route('support')); ?>#faq" class="hover:text-white">FAQ</a></li>
                        <li><a href="<?php echo e(route('track')); ?>" class="hover:text-white">Lacak Pesanan</a></li>
                    </ul>
                </div>

                <div class="md:col-span-3">
                    <h6 class="text-white/45 uppercase font-bold mb-4 tracking-wide">Belanja</h6>
                    <ul class="space-y-2.5 text-white/75">
                        <?php $__currentLoopData = config('catalog.tree', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ckey => $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><a href="<?php echo e(route('products.index', ['category' => $ckey])); ?>" class="hover:text-white"><?php echo e($cat['label']); ?></a></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <li><a href="<?php echo e(route('builder')); ?>" class="hover:text-white">Rakit Skateboard</a></li>
                        <li><a href="<?php echo e(route('brands')); ?>" class="hover:text-white">Semua Brand</a></li>
                        <li><a href="<?php echo e(route('products.index', ['sale' => 1])); ?>" class="hover:text-white">Sale</a></li>
                    </ul>
                </div>

                <div class="col-span-2 md:col-span-3">
                    <h6 class="text-white/45 uppercase font-bold mb-4 tracking-wide">Hubungi Kami</h6>
                    <ul class="space-y-2.5 text-white/75">
                        <li><a href="tel:<?php echo e(config('site.phone')); ?>" class="font-bold text-white hover:text-white text-base"><?php echo e(config('site.phone_display')); ?></a><br><span class="text-white/50">Telepon / WhatsApp</span></li>
                        <li><?php echo e(config('shipping.origin.label')); ?></li>
                        <li><a href="<?php echo e(route('shops.index')); ?>" class="u-link hover:text-white">Lihat lokasi &amp; jam buka</a></li>
                    </ul>
                </div>
            </div>

            <div class="px-4 md:px-6 py-6 border-t border-white/10 flex flex-wrap items-center justify-between gap-3 text-[11px] text-white/45">
                <span>&copy; <?php echo e(date('Y')); ?> Poser Patrol Skateshop. Semua hak dilindungi.</span>
                <span>Jl. Jenderal Sudirman, Jakarta Selatan</span>
            </div>
        </div>
    </footer>

    
    <div id="zoom" class="hidden fixed inset-0 z-[100] bg-black/85 items-center justify-center p-6 cursor-zoom-out"><img alt="" class="max-h-full max-w-full"></div>
    <script>
        document.addEventListener('click', function (e) {
            var z = e.target.closest('[data-zoom]');
            if (z) {
                e.preventDefault();
                var o = document.getElementById('zoom');
                o.querySelector('img').src = z.getAttribute('data-zoom');
                o.classList.remove('hidden'); o.classList.add('flex');
                return;
            }
            if (e.target.closest('#zoom')) {
                var o2 = document.getElementById('zoom');
                o2.classList.add('hidden'); o2.classList.remove('flex');
                return;
            }
            var c = e.target.closest('[data-copy]');
            if (c && navigator.clipboard) {
                navigator.clipboard.writeText(c.getAttribute('data-copy')).then(function () {
                    var t = c.textContent; c.textContent = 'Tersalin';
                    setTimeout(function () { c.textContent = t; }, 1500);
                });
            }
            if (e.target.closest('#menuBtn')) {
                document.getElementById('mobileMenu').classList.toggle('hidden');
            }
        });
        document.addEventListener('change', function (e) {
            var f = e.target.closest('[data-preview]');
            if (f && f.files && f.files[0]) {
                var t = document.querySelector(f.getAttribute('data-preview'));
                if (t) { t.src = URL.createObjectURL(f.files[0]); t.classList.remove('hidden'); }
            }
            var a = e.target.closest('[data-autosubmit]');
            if (a && a.form) { a.form.submit(); }
        });
        (function () {
            var els = document.querySelectorAll('.reveal');
            if (!('IntersectionObserver' in window)) { els.forEach(function (e) { e.classList.add('in'); }); return; }
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
            }, { threshold: 0.1 });
            els.forEach(function (e) { io.observe(e); });
            var h = document.getElementById('siteHeader');
            if (h) { window.addEventListener('scroll', function () { h.classList.toggle('shadow-md', window.scrollY > 8); }, { passive: true }); }
        })();
        (function () {
            var items = document.querySelectorAll('.promo-item');
            if (items.length < 2) return;
            var i = 0;
            setInterval(function () {
                items[i].style.opacity = 0;
                i = (i + 1) % items.length;
                items[i].style.opacity = 1;
            }, 4000);
        })();
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\poser\resources\views/layouts/app.blade.php ENDPATH**/ ?>