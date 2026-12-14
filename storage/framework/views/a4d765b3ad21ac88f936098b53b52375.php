<?php $wished = \App\Support\Wish::has($product->id); ?>
<div class="group relative bg-white border border-[#ececec] rounded-2xl overflow-hidden hover:border-black hover:-translate-y-1 hover:shadow-xl transition duration-300">
    <a href="<?php echo e(route('products.show', $product->id)); ?>" class="block">
        <div class="relative aspect-square bg-[#f4f4f4] overflow-hidden !rounded-none">
            <?php if($product->image_url): ?>
                <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-[1.05] transition-transform duration-500">
            <?php else: ?>
                <div class="w-full h-full flex items-center justify-center text-[#c4c4c4] text-xs">Tanpa foto</div>
            <?php endif; ?>
            <div class="absolute top-2 left-2 flex flex-col gap-1 items-start">
                <?php if($product->on_sale): ?><span class="bg-black text-white text-[10px] font-bold px-2.5 py-1 uppercase rounded-full">-<?php echo e($product->discount_percent); ?>%</span><?php endif; ?>
                <?php if($product->is_new): ?><span class="bg-white text-black border border-black text-[10px] font-bold px-2.5 py-1 uppercase rounded-full">Baru</span><?php endif; ?>
                <?php if($product->stock <= 0): ?><span class="bg-white text-black border border-black text-[10px] font-bold px-2.5 py-1 uppercase rounded-full">Habis</span><?php endif; ?>
            </div>
            <span class="absolute inset-x-3 bottom-3 translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition duration-300 bg-black text-white text-[11px] font-bold uppercase tracking-wide text-center py-2.5 rounded-lg">Lihat produk</span>
        </div>
        <div class="p-3.5 text-xs">
            <?php if($product->brand): ?><p class="text-[#9a9a9a] uppercase tracking-wide text-[10px] mb-0.5"><?php echo e($product->brand); ?></p><?php endif; ?>
            <h3 class="font-bold leading-snug line-clamp-2 min-h-[2.4em]"><?php echo e($product->name); ?></h3>
            <p class="mt-1.5">
                <span class="font-bold">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></span>
                <?php if($product->on_sale): ?><span class="text-[#9a9a9a] line-through ml-1.5">Rp <?php echo e(number_format($product->compare_price, 0, ',', '.')); ?></span><?php endif; ?>
            </p>
            <?php if(($product->reviews_count ?? 0) > 0): ?>
                <p class="mt-1 flex items-center gap-1.5"><?php echo $__env->make('partials.stars', ['value' => $product->reviews_avg_rating], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <span class="text-[#9a9a9a]">(<?php echo e($product->reviews_count); ?>)</span></p>
            <?php endif; ?>
        </div>
    </a>

    
    <?php if(auth()->guard()->check()): ?>
        <form action="<?php echo e(route('wishlist.toggle', $product->id)); ?>" method="POST" class="absolute top-2 right-2">
            <?php echo csrf_field(); ?>
            <button type="submit" aria-label="Wishlist" class="w-8 h-8 rounded-full shadow bg-white/95 hover:bg-black hover:text-white transition flex items-center justify-center">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="<?php echo e($wished ? 'currentColor' : 'none'); ?>" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg>
            </button>
        </form>
    <?php else: ?>
        <a href="<?php echo e(route('login')); ?>" aria-label="Wishlist" class="absolute top-2 right-2 w-8 h-8 rounded-full shadow bg-white/95 hover:bg-black hover:text-white transition flex items-center justify-center">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg>
        </a>
    <?php endif; ?>
</div>
<?php /**PATH C:\xampp\htdocs\poser\resources\views/partials/product-card.blade.php ENDPATH**/ ?>