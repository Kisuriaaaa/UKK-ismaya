<?php $__env->startSection('content'); ?>
<div class="bg-white">
    <div class="max-w-7xl mx-auto py-8 sm:py-16 px-4 sm:px-6 lg:px-8">
        <div class="lg:grid lg:grid-cols-2 lg:gap-x-8 lg:items-start">
            <!-- Image Gallery -->
            <div class="flex flex-col-reverse">
                <div class="w-full aspect-square bg-gray-50 rounded-lg overflow-hidden border border-gray-200">
                     <?php if($product->image): ?>
                        <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-contain p-4">
                     <?php else: ?>
                         <div class="w-full h-full bg-gray-200 flex items-center justify-center text-2xl text-gray-500 font-bold">
                            <?php echo e($product->name); ?> Image
                        </div>
                     <?php endif; ?>
                </div>
                <div class="mt-4 flex items-center justify-center">
                    <a href="<?php echo e(route('wishlist.add', $product->id)); ?>" class="flex items-center gap-2 text-gray-500 hover:text-red-500 transition group">
                        <svg class="w-6 h-6 group-hover:fill-red-500 group-hover:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                        <span class="text-sm font-medium">Favorit Saya (Wishlist)</span>
                    </a>
                </div>
            </div>

            <!-- Product Info -->
            <div class="mt-8 px-0 sm:mt-10 lg:mt-0">
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-gray-900"><?php echo e($product->name); ?></h1>

                <div class="mt-3">
                    <h2 class="sr-only">Product information</h2>
                    <div class="flex flex-wrap items-end gap-3">
                        <p class="text-2xl sm:text-3xl text-orange-600 font-extrabold">Rp <?php echo e(number_format($product->discounted_price, 0, ',', '.')); ?></p>
                        <?php if($product->discount > 0): ?>
                            <span class="bg-red-500 text-white text-sm font-bold px-2 py-0.5 rounded-md">-<?php echo e($product->discount); ?>%</span>
                            <p class="text-base text-gray-400 line-through">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mt-6">
                    <h3 class="sr-only">Description</h3>
                    <div class="text-sm sm:text-base text-gray-700 space-y-6">
                        <p><?php echo e($product->description); ?></p>
                    </div>
                </div>

                <div class="mt-6">
                    <div class="flex flex-wrap items-center gap-3 mb-6">
                        <span class="text-gray-700 text-sm font-medium">Kuantitas</span>
                        <div class="flex items-center border border-gray-300 rounded-sm">
                            <button type="button" onclick="decrementQuantity()" class="px-3 py-2 text-gray-600 hover:bg-gray-100 border-r border-gray-300 text-lg leading-none">-</button>
                            <input type="text" id="quantity_display" value="1" class="w-12 text-center border-none focus:ring-0 text-gray-900 text-sm" readonly>
                            <button type="button" onclick="incrementQuantity()" class="px-3 py-2 text-gray-600 hover:bg-gray-100 border-l border-gray-300 text-lg leading-none">+</button>
                        </div>
                        <span class="text-sm text-gray-500">Tersedia <?php echo e($product->stock ?? 50); ?> buah</span>
                    </div>

                    <?php if(!auth()->check() || auth()->user()->role !== 'admin'): ?>
                    <div class="flex flex-col sm:flex-row gap-3 mt-6">
                        <form action="<?php echo e(route('cart.add', $product->id)); ?>" method="GET" id="addToCartForm" class="flex-1">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="quantity" id="cart_quantity" value="1">
                            <button type="submit" class="w-full bg-red-50 border border-red-500 rounded-sm py-3 sm:py-4 px-4 flex items-center justify-center text-sm sm:text-base font-medium text-red-500 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition">
                                <svg class="h-5 w-5 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                Masukkan Keranjang
                            </button>
                        </form>

                        <form action="<?php echo e(route('buy_now', $product->id)); ?>" method="POST" id="buyNowForm" class="flex-1">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="quantity" id="buy_quantity" value="1">
                            <button type="submit" class="w-full bg-red-500 border border-transparent rounded-sm py-3 sm:py-4 px-4 flex items-center justify-center text-sm sm:text-base font-medium text-white hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition">
                                Beli Sekarang
                            </button>
                        </form>
                    </div>
                    <?php else: ?>
                    <div class="mt-8 p-4 bg-orange-50 border border-orange-200 rounded-xl">
                        <p class="text-sm font-bold text-orange-800 flex items-start gap-2">
                            <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Anda masuk sebagai Admin. Fitur belanja dinonaktifkan untuk fokus ke pengelolaan toko.
                        </p>
                        <div class="mt-4 flex flex-col sm:flex-row gap-3">
                            <a href="<?php echo e(route('admin.products.edit', $product->id)); ?>" class="inline-flex justify-center items-center px-4 py-2 bg-orange-600 border border-transparent rounded-lg font-bold text-white hover:bg-orange-700 transition shadow-sm text-sm">
                                Ubah Produk Ini
                            </a>
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="inline-flex justify-center items-center px-4 py-2 border border-gray-300 rounded-lg font-bold text-gray-700 bg-white hover:bg-gray-50 transition shadow-sm text-sm">
                                Kembali ke Dashboard
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>

                <section aria-labelledby="details-heading" class="mt-10 sm:mt-12">
                     <h2 id="details-heading" class="sr-only">Additional Details</h2>
                     <div class="border-t divide-y divide-gray-200">
                         <!-- Rating Section -->
                     <div class="py-6">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-3">
                            <h3 class="text-lg sm:text-xl font-bold text-gray-900">
                                Penilaian Produk (<?php echo e($ratings->count()); ?>)
                            </h3>
                            <div class="flex items-center gap-2">
                                <div class="flex text-yellow-400">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <?php if($i <= round($product->average_rating)): ?>
                                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <?php else: ?>
                                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                </div>
                                <span class="text-sm font-medium text-gray-500"><?php echo e(number_format($product->average_rating, 1)); ?> dari 5</span>
                            </div>
                        </div>

                        <!-- Rating Form (Only for verified buyers with completed orders) -->
                        <?php if($canRate): ?>
                        <div class="bg-gray-50 p-4 sm:p-6 rounded-xl mb-8 border border-gray-100">
                             <form action="<?php echo e(route('products.ratings.store', $product->id)); ?>" method="POST" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <h4 class="text-sm font-bold text-gray-900 mb-4 uppercase tracking-wide">Beri Penilaian</h4>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
                                    <div class="flex flex-wrap gap-2 sm:gap-4">
                                        <?php $__currentLoopData = [5,4,3,2,1]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <label class="flex items-center gap-1 cursor-pointer bg-white border border-gray-200 rounded-full px-3 py-1.5 hover:border-orange-400 transition has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50">
                                            <input type="radio" name="rating" value="<?php echo e($r); ?>" class="accent-orange-600 w-3.5 h-3.5" required>
                                            <span class="text-sm text-gray-600 whitespace-nowrap"><?php echo e($r); ?> ★</span>
                                        </label>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label for="comment" class="block text-sm font-medium text-gray-700 mb-1">Komentar (Opsional)</label>
                                    <textarea name="comment" id="comment" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 text-sm" placeholder="Bagaimana kualitas produk ini?"></textarea>
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Foto (Opsional)</label>
                                    <input type="file" name="image" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100 transition">
                                </div>
                                <button type="submit" class="bg-orange-600 text-white px-4 py-2 rounded-lg font-bold text-sm hover:bg-orange-700 transition">Kirim Penilaian</button>
                             </form>
                        </div>
                        <?php endif; ?>

                        <!-- Ratings List -->
                        <div class="space-y-6">
                            <?php $__empty_1 = true; $__currentLoopData = $ratings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rating): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="flex gap-3 sm:gap-4 border-b border-gray-100 pb-6 last:border-0 last:pb-0">
                                <div class="flex-shrink-0">
                                    <div class="w-9 h-9 sm:w-10 sm:h-10 bg-gray-200 rounded-full flex items-center justify-center text-gray-500 font-bold text-sm">
                                        <?php echo e(substr($rating->user->name, 0, 1)); ?>

                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between mb-1 gap-2">
                                        <h4 class="text-sm font-bold text-gray-900 truncate"><?php echo e($rating->user->name); ?></h4>
                                        <span class="text-xs text-gray-400 shrink-0"><?php echo e($rating->created_at->diffForHumans()); ?></span>
                                    </div>
                                    <div class="flex text-yellow-400 mb-2">
                                        <?php for($i = 0; $i < 5; $i++): ?>
                                            <svg class="w-3 h-3 <?php echo e($i < $rating->rating ? 'fill-current' : 'text-gray-200'); ?>" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <?php endfor; ?>
                                    </div>
                                    <p class="text-sm text-gray-600 leading-relaxed mb-2"><?php echo e($rating->comment); ?></p>
                                    <?php if($rating->image): ?>
                                        <div class="mt-2">
                                            <a href="<?php echo e(asset('storage/' . $rating->image)); ?>" target="_blank" class="block w-20 h-20 sm:w-24 sm:h-24 rounded-lg overflow-hidden border border-gray-200 hover:border-orange-500 transition">
                                                <img src="<?php echo e(asset('storage/' . $rating->image)); ?>" alt="Rating Image" class="w-full h-full object-cover">
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="text-center py-8 text-gray-500 bg-gray-50 rounded-xl text-sm">
                                Belum ada penilaian untuk produk ini.
                            </div>
                            <?php endif; ?>
                        </div>
                     </div>
                     </div>
                </section>
            </div>
        </div>
        
        <!-- Related Products -->
        <section aria-labelledby="related-heading" class="mt-12 sm:mt-16 lg:mt-24">
            <h2 id="related-heading" class="text-base sm:text-lg font-bold text-gray-900">Produk Serupa yang Kamu Suka</h2>

            <div class="mt-6 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-2 sm:gap-3">
                <?php $__currentLoopData = $relatedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="group relative flex flex-col bg-white hover:shadow-lg transition shadow-sm border border-transparent hover:border-orange-500 duration-200 rounded-sm">
                    <!-- Product Image -->
                    <a href="<?php echo e(route('products.show', $related->slug)); ?>" class="relative aspect-square bg-white block overflow-hidden">
                        <div class="absolute inset-0 flex items-center justify-center">
                             <?php if($related->image): ?>
                                <img src="<?php echo e(asset('storage/' . $related->image)); ?>" alt="<?php echo e($related->name); ?>" class="w-full h-full object-contain p-4">
                             <?php else: ?>
                                <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400 text-xs font-bold text-center px-1">
                                    <?php echo e($related->name); ?>

                                </div>
                             <?php endif; ?>
                        </div>
                    </a>

                    <!-- Product Info -->
                    <div class="p-2 flex flex-col flex-1">
                        <h3 class="text-xs text-gray-900 mb-1 leading-tight line-clamp-2 min-h-[2.5em]">
                            <a href="<?php echo e(route('products.show', $related->slug)); ?>">
                                <?php echo e($related->name); ?>

                            </a>
                        </h3>
                        
                        <div class="mt-auto">
                            <span class="text-[9px] border border-orange-500 text-orange-500 px-0.5 mb-1 inline-block">Grosir</span>
                            <div class="flex items-center justify-between flex-wrap gap-1">
                                <div>
                                    <span class="text-xs sm:text-sm font-semibold text-orange-600">Rp <?php echo e(number_format($related->price, 0, ',', '.')); ?></span>
                                </div>
                                <div class="text-[10px] text-gray-500 hidden sm:block">10RB+ Terjual</div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>
    </div>
</div>
<script>
    function incrementQuantity() {
        var qtyInput = document.getElementById('quantity_display');
        var currentQty = parseInt(qtyInput.value);
        var newQty = currentQty + 1;
        
        qtyInput.value = newQty;
        updateHiddenInputs(newQty);
    }

    function decrementQuantity() {
        var qtyInput = document.getElementById('quantity_display');
        var currentQty = parseInt(qtyInput.value);
        if (currentQty > 1) {
            var newQty = currentQty - 1;
            qtyInput.value = newQty;
            updateHiddenInputs(newQty);
        }
    }

    function updateHiddenInputs(qty) {
        document.getElementById('cart_quantity').value = qty;
        document.getElementById('buy_quantity').value = qty;
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\UKK XII RPL 2\UKK-ismaya\resources\views/products/show.blade.php ENDPATH**/ ?>