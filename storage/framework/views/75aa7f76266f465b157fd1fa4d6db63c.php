<?php $__env->startSection('content'); ?>
<div class="bg-white">
    <div class="max-w-7xl mx-auto py-8 sm:py-16 px-4 sm:px-6 lg:px-8">
        <?php if(request('search')): ?>
        <div class="flex items-center gap-3 flex-wrap">
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-gray-900 font-sans">Hasil pencarian</h1>
            <span class="bg-orange-100 text-orange-700 text-sm font-semibold px-3 py-0.5 rounded-full">"<?php echo e(request('search')); ?>"</span>
            <span class="text-sm text-gray-400"><?php echo e($products->total()); ?> produk ditemukan</span>
        </div>
        <?php else: ?>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-gray-900 font-sans">Temukan merchendise Favoritmu</h1>
        <?php endif; ?>

        <div class="mt-6 lg:grid lg:grid-cols-4 lg:gap-x-8">
            <!-- Sidebar / Filters (Desktop) -->
            <div class="hidden lg:block space-y-4">
                <h3 class="text-lg font-medium text-gray-900">Categories</h3>
                <ul class="space-y-3 pb-6 border-b border-gray-200 text-sm font-medium text-gray-900">
                    <li>
                        <a href="<?php echo e(route('products.index', request('search') ? ['search' => request('search')] : [])); ?>" class="<?php if(!request('category')): ?> text-orange-600 <?php else: ?> text-gray-500 <?php endif; ?> hover:text-orange-600">
                            Semua Kategori
                        </a>
                    </li>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li>
                        <a href="<?php echo e(route('products.index', array_filter(['category' => $category->slug, 'search' => request('search')]))); ?>" class="<?php if(request('category') == $category->slug): ?> text-orange-600 <?php else: ?> text-gray-500 <?php endif; ?> hover:text-orange-600">
                            <?php echo e($category->name); ?>

                        </a>
                    </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>

            <!-- Mobile Category Filter -->
            <div class="lg:hidden mb-4">
                <button id="mobile-filter-btn" onclick="toggleMobileFilter()"
                    class="flex items-center justify-between w-full px-4 py-3 bg-white border border-gray-200 rounded-xl shadow-sm text-sm font-semibold text-gray-700 hover:border-orange-400 transition">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                        </svg>
                        Filter Kategori
                        <?php if(request('category')): ?>
                            <span class="ml-1 bg-orange-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">1</span>
                        <?php endif; ?>
                    </span>
                    <svg id="filter-chevron" class="w-4 h-4 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div id="mobile-filter-panel" class="hidden mt-2 p-4 bg-white border border-gray-100 rounded-xl shadow-md">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Pilih Kategori</p>
                    <div class="flex flex-wrap gap-2">
                        <a href="<?php echo e(route('products.index')); ?>"
                            class="px-3 py-1.5 rounded-full text-sm font-medium border transition
                                <?php echo e(!request('category') ? 'bg-orange-500 text-white border-orange-500' : 'bg-white text-gray-600 border-gray-200 hover:border-orange-400 hover:text-orange-600'); ?>">
                            Semua
                        </a>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('products.index', ['category' => $category->slug])); ?>"
                            class="px-3 py-1.5 rounded-full text-sm font-medium border transition
                                <?php echo e(request('category') == $category->slug ? 'bg-orange-500 text-white border-orange-500' : 'bg-white text-gray-600 border-gray-200 hover:border-orange-400 hover:text-orange-600'); ?>">
                            <?php echo e($category->name); ?>

                        </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="mt-2 lg:mt-0 lg:col-span-3">
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-3 xl:grid-cols-4 gap-2 sm:gap-3">
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="group relative flex flex-col bg-white hover:shadow-lg transition shadow-sm border border-transparent hover:border-orange-500 duration-200 rounded-sm">
                        <!-- Product Image -->
                        <a href="<?php echo e(route('products.show', $product->slug)); ?>" class="relative aspect-square bg-white block overflow-hidden">
                            <div class="absolute inset-0 flex items-center justify-center">
                                 <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-contain text-xs text-gray-400">
                            </div>
                            <!-- Badge -->
                            <?php if($loop->index == 0): ?>
                            <div class="absolute top-0 left-0 bg-yellow-400 text-white text-[10px] font-bold px-1 py-0.5 pointer-events-none">Popular</div>
                            <?php elseif($loop->index == 1): ?>
                            <div class="absolute top-0 left-0 bg-red-600 text-white text-[10px] font-bold px-1 py-0.5 pointer-events-none">Mall</div>
                            <?php endif; ?>
                        </a>

                        <!-- Admin Edit Button (Moved Outside Link) -->
                        <?php if(auth()->check() && auth()->user()->role === 'admin'): ?>
                        <a href="<?php echo e(route('admin.products.edit', $product->id)); ?>" class="absolute top-0 right-0 p-2 bg-orange-600 text-white rounded-bl-lg hover:bg-orange-700 transition z-20 shadow-sm" title="Edit Produk">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        </a>
                        <?php endif; ?>
                        <!-- Product Info -->
                        <div class="p-2 flex flex-col flex-1">
                            <h3 class="text-xs text-gray-900 mb-1 leading-tight line-clamp-2 min-h-[2.5em]">
                                <a href="<?php echo e(route('products.show', $product->slug)); ?>">
                                    <span aria-hidden="true" class="absolute inset-0"></span>
                                    <?php echo e($product->name); ?>

                                </a>
                            </h3>
                            <div class="mt-auto">
                                <span class="text-[9px] border border-orange-500 text-orange-500 px-0.5 mb-1 inline-block">Grosir</span>
                                <div class="flex items-center justify-between flex-wrap gap-1">
                                    <p class="text-xs sm:text-sm font-semibold text-orange-600">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></p>
                                    <div class="text-[10px] text-gray-500 hidden sm:block">10RB+ Terjual</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="mt-10">
                    <?php echo e($products->withQueryString()->links()); ?>

                </div>

                <?php if($products->isEmpty()): ?>
                <div class="flex flex-col items-center justify-center py-20 text-center">
                    <div class="w-20 h-20 bg-orange-50 rounded-full flex items-center justify-center mb-5">
                        <svg class="w-10 h-10 text-orange-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-700 mb-2">Produk tidak ditemukan</h3>
                    <p class="text-sm text-gray-400 max-w-xs mb-6">
                        Tidak ada produk yang cocok dengan
                        <?php if(request('search')): ?> "<span class="font-semibold text-gray-600"><?php echo e(request('search')); ?></span>" <?php endif; ?>.
                        Coba kata kunci lain atau hapus filter.
                    </p>
                    <a href="<?php echo e(route('products.index')); ?>" class="bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold px-6 py-2.5 rounded-xl transition">
                        Lihat Semua Produk
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function toggleMobileFilter() {
    const panel = document.getElementById('mobile-filter-panel');
    const chevron = document.getElementById('filter-chevron');
    const isHidden = panel.classList.contains('hidden');
    panel.classList.toggle('hidden', !isHidden);
    chevron.style.transform = isHidden ? 'rotate(180deg)' : '';
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\UKK XII RPL 2\UKK-ismaya\resources\views/products/index.blade.php ENDPATH**/ ?>