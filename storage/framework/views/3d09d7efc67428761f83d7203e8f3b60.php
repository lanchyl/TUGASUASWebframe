<?php $__env->startSection('title', 'Menu'); ?>

<?php $__env->startSection('content'); ?>
    
    <section class="hero-pattern text-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-14">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-orange-200 text-xs font-semibold tracking-wide uppercase mb-4">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        Buka &bull; Siap melayani
                    </div>
                    <p class="text-orange-200/90 text-sm font-medium mb-1">Selamat datang di</p>
                    <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                        Mau makan apa <span class="text-orange-400">hari ini?</span>
                    </h1>
                    <p class="mt-3 text-stone-300 text-sm sm:text-base max-w-lg">Pilih menu favoritmu, pesan langsung dari meja, dan kami siapkan dengan sepenuh hati.</p>
                    <div class="mt-5 flex flex-wrap items-center gap-3 text-sm">
                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white/10 text-stone-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-orange-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></svg>
                            Meja <span class="font-semibold text-white"><?php echo e($table); ?></span>
                        </span>
                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white/10 text-stone-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-orange-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            Pesan cepat, tanpa antre
                        </span>
                    </div>
                </div>
                <div class="hidden md:block">
                    <div class="bg-white/10 backdrop-blur border border-white/15 rounded-2xl px-6 py-5 text-center min-w-[170px]">
                        <p class="text-3xl font-extrabold text-white"><?php echo e(count($menus)); ?></p>
                        <p class="text-stone-300 text-sm mt-1">Pilihan menu</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="h-6 bg-stone-50 rounded-t-[1.75rem]"></div>
    </section>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 pb-10 -mt-1">
        

        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold text-stone-900">Daftar Menu</h2>
                <p class="text-sm text-stone-500">Silakan pilih menu yang kamu suka</p>
            </div>
            <div class="flex flex-wrap items-center gap-2" id="category-filters">
                <button type="button" data-filter="all"
                        class="filter-btn px-4 py-2 rounded-full text-sm font-semibold border bg-orange-600 text-white border-orange-600 shadow-sm shadow-orange-100 transition">
                    Semua
                </button>
                <button type="button" data-filter="Makanan"
                        class="filter-btn px-4 py-2 rounded-full text-sm font-semibold border bg-white text-stone-600 border-stone-200 hover:border-orange-200 hover:text-orange-600 transition">
                    Makanan
                </button>
                <button type="button" data-filter="Minuman"
                        class="filter-btn px-4 py-2 rounded-full text-sm font-semibold border bg-white text-stone-600 border-stone-200 hover:border-orange-200 hover:text-orange-600 transition">
                    Minuman
                </button>
            </div>
        </div>

        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php ($isAvailable = $menu['available'] ?? true); ?>
                <?php ($desc = $menu['description'] ?? 'Menu lezat pilihan warung kami, dibuat dari bahan segar berkualitas.'); ?>
                <?php ($img = $menu['image'] ?? 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=800&q=80'); ?>
                <article class="menu-card group bg-white rounded-2xl border border-stone-200/80 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col <?php echo e($isAvailable ? '' : 'opacity-90'); ?>"
                         data-category="<?php echo e($menu['category']); ?>">
                    <div class="relative overflow-hidden aspect-[4/3] bg-stone-100">
                        <img src="<?php echo e($img); ?>" alt="<?php echo e($menu['name']); ?>" loading="lazy"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 <?php echo e($isAvailable ? '' : 'grayscale-[30%]'); ?>">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent"></div>
                        <div class="absolute top-3 left-3 flex items-center gap-2">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/95 text-stone-700 shadow-sm backdrop-blur">
                                <?php echo e($menu['category']); ?>

                            </span>
                        </div>
                        <div class="absolute top-3 right-3">
                            <?php if($isAvailable): ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-500 text-white shadow-sm">
                                    <span class="h-1.5 w-1.5 rounded-full bg-white"></span> Tersedia
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-rose-500 text-white shadow-sm">
                                    Habis
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="p-4 flex flex-col flex-1">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-stone-900 leading-snug"><?php echo e($menu['name']); ?></h3>
                            <p class="mt-1.5 text-sm text-stone-500 leading-relaxed line-clamp-2"><?php echo e($desc); ?></p>
                        </div>

                        <div class="mt-4 flex items-end justify-between gap-2">
                            <div>
                                <p class="text-[11px] uppercase tracking-wide text-stone-400 font-semibold">Harga</p>
                                <p class="text-xl font-extrabold text-orange-600">Rp <?php echo e(number_format($menu['price'], 0, ',', '.')); ?></p>
                            </div>
                        </div>

                        <form action="<?php echo e(route('cart.add')); ?>" method="POST" class="mt-4 space-y-3">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="menu_id" value="<?php echo e($menu['id']); ?>">

                            <div class="flex items-center gap-2">
                                <div class="inline-flex items-center border border-stone-200 rounded-xl overflow-hidden bg-stone-50 shrink-0">
                                    <button type="button" onclick="stepQty(this, -1)" <?php if(!$isAvailable): echo 'disabled'; endif; ?>
                                            class="h-9 w-9 inline-flex items-center justify-center text-stone-600 hover:bg-stone-100 hover:text-orange-600 disabled:opacity-40 disabled:hover:bg-transparent transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                    </button>
                                    <input type="number" name="qty" value="0" min="0" max="50" <?php if(!$isAvailable): echo 'disabled'; endif; ?>
                                           class="w-10 h-9 text-center text-sm font-semibold bg-transparent focus:outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                    <button type="button" onclick="stepQty(this, 1)" <?php if(!$isAvailable): echo 'disabled'; endif; ?>
                                            class="h-9 w-9 inline-flex items-center justify-center text-stone-600 hover:bg-stone-100 hover:text-orange-600 disabled:opacity-40 disabled:hover:bg-transparent transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                    </button>
                                </div>
                                <input type="text" name="note" placeholder="Catatan (opsional)"
                                       <?php if(!$isAvailable): echo 'disabled'; endif; ?>
                                       class="flex-1 min-w-0 h-9 text-sm border border-stone-200 rounded-xl px-3 bg-white placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-orange-400 disabled:bg-stone-50 disabled:text-stone-400 transition">
                            </div>

                            <button type="submit" <?php if(!$isAvailable): echo 'disabled'; endif; ?>
                                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold transition <?php echo e($isAvailable ? 'bg-orange-600 text-white hover:bg-orange-700 shadow-sm shadow-orange-200 active:scale-[0.99]' : 'bg-stone-100 text-stone-400 cursor-not-allowed border border-stone-200'); ?>">
                                <?php if($isAvailable): ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                                    Tambah ke Keranjang
                                <?php else: ?>
                                    Sedang Habis
                                <?php endif; ?>
                            </button>
                        </form>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <p id="empty-filter" class="hidden mt-8 text-center text-stone-500 text-sm py-10">Tidak ada menu di kategori ini.</p>
    </div>

    <script>
        function stepQty(btn, delta) {
            const wrap = btn.parentElement;
            const input = wrap.querySelector('input[name="qty"]');
            const next = Math.max(0, Math.min(50, (parseInt(input.value, 10) || 0) + delta));
            input.value = next;
        }

        const filterBtns = document.querySelectorAll('.filter-btn');
        const cards = document.querySelectorAll('.menu-card');
        const emptyState = document.getElementById('empty-filter');

        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const filter = btn.dataset.filter;
                filterBtns.forEach((b) => {
                    const active = b.dataset.filter === filter;
                    b.className = 'filter-btn px-4 py-2 rounded-full text-sm font-semibold border transition ' +
                        (active
                            ? 'bg-orange-600 text-white border-orange-600 shadow-sm shadow-orange-100'
                            : 'bg-white text-stone-600 border-stone-200 hover:border-orange-200 hover:text-orange-600');
                });
                let visible = 0;
                cards.forEach((card) => {
                    const show = filter === 'all' || card.dataset.category === filter;
                    card.classList.toggle('hidden', !show);
                    if (show) visible++;
                });
                emptyState.classList.toggle('hidden', visible !== 0);
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\uland\Herd\tugasuas\resources\views/umkm/menu.blade.php ENDPATH**/ ?>