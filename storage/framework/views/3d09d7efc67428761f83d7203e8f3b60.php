

<?php $__env->startSection('title', 'Menu'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h1 class="text-2xl font-bold">Menu </h1>
            <p class="text-sm text-stone-600">Tampilan Menu.</p>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="mb-4 px-4 py-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div class="flex items-center gap-2 text-sm" id="category-filters">
            <button type="button" data-filter="all"
                    class="filter-btn px-3 py-1.5 rounded-lg border bg-stone-900 text-white border-stone-900">
                Semua
            </button>
            <button type="button" data-filter="Makanan"
                    class="filter-btn px-3 py-1.5 rounded-lg border bg-white text-stone-700 border-stone-300 hover:bg-stone-50">
                Makanan
            </button>
            <button type="button" data-filter="Minuman"
                    class="filter-btn px-3 py-1.5 rounded-lg border bg-white text-stone-700 border-stone-300 hover:bg-stone-50">
                Minuman
            </button>
        </div>

        <a href="<?php echo e(route('cart.index')); ?>" class="text-sm font-medium text-orange-600 hover:underline">
            Lihat Keranjang &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php ($isAvailable = $menu['available'] ?? true); ?>
            <div class="menu-card bg-white rounded-xl border border-stone-200 p-4 flex flex-col justify-between gap-3"
                 data-category="<?php echo e($menu['category']); ?>">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs px-2 py-0.5 rounded-full bg-stone-100 text-stone-700"><?php echo e($menu['category']); ?></span>
                        <span class="text-xs font-medium <?php echo e($isAvailable ? 'text-emerald-700' : 'text-rose-600'); ?>">
                            <?php echo e($isAvailable ? 'Tersedia' : 'Habis'); ?>

                        </span>
                    </div>
                    <h2 class="text-lg font-semibold mt-2"><?php echo e($menu['name']); ?></h2>
                    <p class="text-orange-600 font-bold mt-1">Rp <?php echo e(number_format($menu['price'], 0, ',', '.')); ?></p>
                </div>

                <form action="<?php echo e(route('cart.add')); ?>" method="POST" class="flex flex-wrap sm:flex-nowrap gap-2">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="menu_id" value="<?php echo e($menu['id']); ?>">

                    <div class="flex items-center border border-stone-300 rounded-lg overflow-hidden shrink-0">
                        <button type="button" onclick="stepQty(this, -1)" <?php if(!$isAvailable): echo 'disabled'; endif; ?>
                                class="px-2.5 py-1.5 text-sm bg-stone-50 hover:bg-stone-100 disabled:opacity-40">-</button>
                        <input type="number" name="qty" value="1" min="1" max="50" <?php if(!$isAvailable): echo 'disabled'; endif; ?>
                               class="w-12 text-center text-sm py-1.5 focus:outline-none">
                        <button type="button" onclick="stepQty(this, 1)" <?php if(!$isAvailable): echo 'disabled'; endif; ?>
                                class="px-2.5 py-1.5 text-sm bg-stone-50 hover:bg-stone-100 disabled:opacity-40">+</button>
                    </div>

                    <input type="text" name="note" placeholder="Catatan (opsional, misal: pedas)"
                           <?php if(!$isAvailable): echo 'disabled'; endif; ?>
                           class="flex-1 min-w-0 text-sm border border-stone-300 rounded-lg px-3 py-1.5 disabled:bg-stone-50">

                    <button type="submit" <?php if(!$isAvailable): echo 'disabled'; endif; ?>
                            class="px-3 py-1.5 rounded-lg text-sm font-medium shrink-0 <?php echo e($isAvailable ? 'bg-orange-600 text-white hover:bg-orange-700' : 'bg-stone-200 text-stone-400 cursor-not-allowed'); ?>">
                        + Keranjang
                    </button>
                </form>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <script>
        function stepQty(btn, delta) {
            const input = btn.parentElement.querySelector('input[name="qty"]');
            const next = Math.max(1, Math.min(50, (parseInt(input.value, 10) || 1) + delta));
            input.value = next;
        }

        document.querySelectorAll('.filter-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                const filter = btn.dataset.filter;

                document.querySelectorAll('.filter-btn').forEach((b) => {
                    b.className = 'filter-btn px-3 py-1.5 rounded-lg border bg-white text-stone-700 border-stone-300 hover:bg-stone-50';
                });
                btn.className = 'filter-btn px-3 py-1.5 rounded-lg border bg-stone-900 text-white border-stone-900';

                document.querySelectorAll('.menu-card').forEach((card) => {
                    const cat = card.dataset.category;
                    card.classList.toggle('hidden', filter !== 'all' && cat !== filter);
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\uland\Herd\tugasuas\resources\views/umkm/menu.blade.php ENDPATH**/ ?>