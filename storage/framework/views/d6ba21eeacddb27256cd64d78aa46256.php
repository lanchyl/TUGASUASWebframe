<?php $__env->startSection('title', 'Keranjang Pesanan'); ?>

<?php $__env->startSection('content'); ?>
    <div class="bg-gradient-to-b from-orange-50 to-stone-50 border-b border-orange-100/60">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
            <p class="text-sm font-semibold text-orange-600 mb-1">Pesanan kamu</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 tracking-tight">Keranjang Pesanan</h1>
            <p class="text-stone-500 text-sm mt-1">Periksa kembali pesananmu sebelum dikirim ke dapur.</p>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
        

        <?php if(empty($cart)): ?>
            <div class="bg-white rounded-2xl border border-stone-200 p-10 sm:p-14 text-center shadow-sm">
                <div class="mx-auto mb-4 h-16 w-16 rounded-2xl bg-orange-50 text-orange-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                </div>
                <h2 class="text-lg font-bold text-stone-900">Keranjang masih kosong</h2>
                <p class="text-stone-500 text-sm mt-1 mb-6">Yuk, pilih menu favoritmu dulu.</p>
                <a href="<?php echo e(route('menu.show', 'A01')); ?>" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-orange-600 text-white font-semibold hover:bg-orange-700 shadow-sm shadow-orange-200 transition">
                    Lihat Menu
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
                <div class="lg:col-span-2 space-y-4">
                    <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php ($img = $item['image'] ?? 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=200&q=70'); ?>
                        <div class="bg-white rounded-2xl border border-stone-200 p-4 sm:p-5 shadow-sm flex gap-4">
                            <img src="<?php echo e($img); ?>" alt="<?php echo e($item['name']); ?>" class="h-24 w-24 sm:h-28 sm:w-28 rounded-xl object-cover bg-stone-100 shrink-0">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <h3 class="font-bold text-stone-900 leading-snug"><?php echo e($item['name']); ?></h3>
                                        <p class="text-sm text-orange-600 font-semibold mt-0.5">Rp <?php echo e(number_format($item['price'], 0, ',', '.')); ?></p>
                                    </div>
                                    <p class="font-bold text-stone-900 whitespace-nowrap">Rp <?php echo e(number_format($item['price'] * $item['qty'], 0, ',', '.')); ?></p>
                                </div>
                                <p class="text-xs text-stone-500 mt-2">
                                    <span class="font-medium text-stone-600">Catatan:</span> <?php echo e($item['note'] ?: '-'); ?>

                                </p>
                                <div class="mt-3 flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-stone-100 text-stone-700 text-xs font-semibold">Qty: <?php echo e($item['qty']); ?></span>

                                    <details class="relative">
                                        <summary class="list-none cursor-pointer inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-stone-200 text-xs font-medium text-stone-700 hover:bg-stone-50 hover:border-stone-300 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
                                            Edit
                                        </summary>
                                        <form action="<?php echo e(route('cart.update', $key)); ?>" method="POST" class="mt-3 p-4 bg-stone-50 border border-stone-200 rounded-xl space-y-3 w-full sm:w-80">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>

                                            <div>
                                                <label class="block text-xs font-medium text-stone-600 mb-1">Menu</label>
                                                <select name="menu_id" class="w-full border border-stone-200 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-orange-400">
                                                    <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <?php ($avail = $m['available'] ?? true); ?>
                                                        <option value="<?php echo e($m['id']); ?>"
                                                            <?php if((int) ($item['id'] ?? 0) === (int) $m['id']): echo 'selected'; endif; ?>
                                                            <?php if(!$avail): echo 'disabled'; endif; ?>>
                                                            <?php echo e($m['name']); ?> (Rp <?php echo e(number_format($m['price'], 0, ',', '.')); ?>)<?php echo e($avail ? '' : ' - Habis'); ?>

                                                        </option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </select>
                                            </div>

                                            <div>
                                                <label class="block text-xs font-medium text-stone-600 mb-1">Jumlah</label>
                                                <input type="number" name="qty" value="<?php echo e($item['qty']); ?>" min="1" max="50" required
                                                       class="w-full border border-stone-200 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-orange-400">
                                            </div>

                                            <div>
                                                <label class="block text-xs font-medium text-stone-600 mb-1">Catatan</label>
                                                <input type="text" name="note" value="<?php echo e($item['note'] ?? ''); ?>" placeholder="Contoh: pedas, tanpa bawang"
                                                       class="w-full border border-stone-200 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-orange-400">
                                            </div>

                                            <button type="submit" class="w-full bg-orange-600 text-white rounded-lg py-2 text-sm font-semibold hover:bg-orange-700 transition">
                                                Simpan Perubahan
                                            </button>
                                        </form>
                                    </details>

                                    <form action="<?php echo e(route('cart.remove', $key)); ?>" method="POST" class="inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 border border-rose-100 text-xs font-medium hover:bg-rose-100 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <div class="flex items-center justify-between pt-2">
                        <a href="<?php echo e(route('menu.show', 'A01')); ?>" class="inline-flex items-center gap-2 text-sm font-medium text-stone-600 hover:text-orange-600 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                            Tambah menu lain
                        </a>
                        <form action="<?php echo e(route('cart.clear')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="text-sm text-rose-600 hover:text-rose-700 hover:underline transition">
                                Kosongkan keranjang
                            </button>
                        </form>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-stone-200 p-5 sm:p-6 shadow-sm lg:sticky lg:top-24">
                    <h2 class="text-lg font-bold text-stone-900">Ringkasan Pesanan</h2>
                    <div class="mt-4 space-y-3 text-sm">
                        <div class="flex items-center justify-between text-stone-600">
                            <span>Jumlah item</span>
                            <span class="font-medium text-stone-900"><?php echo e(collect($cart)->sum('qty')); ?> item</span>
                        </div>
                        <div class="flex items-center justify-between text-stone-600">
                            <span>Subtotal</span>
                            <span class="font-medium text-stone-900">Rp <?php echo e(number_format($total, 0, ',', '.')); ?></span>
                        </div>
                        <div class="border-t border-dashed border-stone-200 pt-3 flex items-center justify-between">
                            <span class="font-semibold text-stone-900">Total</span>
                            <span class="text-xl font-extrabold text-orange-600">Rp <?php echo e(number_format($total, 0, ',', '.')); ?></span>
                        </div>
                    </div>

                    <form id="checkout-form" action="<?php echo e(route('checkout.store')); ?>" method="POST" class="mt-5">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="payment_method" id="payment_method_input" value="<?php echo e(old('payment_method', 'Tunai')); ?>">

                        <button type="button" id="open-checkout-modal" class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-orange-600 text-white font-semibold hover:bg-orange-700 shadow-sm shadow-orange-200 transition active:scale-[0.99]">
                            Kirim Pesanan
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </button>

                        
                        <div id="checkout-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" aria-modal="true" role="dialog">
                            <div id="checkout-backdrop" class="absolute inset-0 bg-stone-900/50 backdrop-blur-[2px]"></div>
                            <div class="relative w-full max-w-md rounded-2xl bg-white shadow-2xl border border-stone-200 p-6 sm:p-7">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <h3 class="text-lg font-extrabold text-stone-900">Konfirmasi Pesanan</h3>
                                        <p class="mt-1 text-sm text-stone-500">Pilih metode pembayaran lalu kirim pesananmu.</p>
                                    </div>
                                    <button type="button" id="close-checkout-modal" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-stone-400 hover:bg-stone-100 hover:text-stone-600 transition" aria-label="Tutup">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                    </button>
                                </div>

                                <div class="mt-5 rounded-xl bg-stone-50 border border-stone-200 px-4 py-3 flex items-center justify-between">
                                    <span class="text-sm text-stone-600">Total pembayaran</span>
                                    <span class="text-lg font-extrabold text-orange-600">Rp <?php echo e(number_format($total, 0, ',', '.')); ?></span>
                                </div>

                                <div class="mt-5">
                                    <p class="text-sm font-semibold text-stone-800 mb-3">Metode pembayaran</p>
                                    <div class="space-y-2.5">
                                        <label class="payment-option flex items-center gap-3 p-3.5 rounded-xl border border-stone-200 cursor-pointer hover:border-orange-200 hover:bg-orange-50/40 transition has-[:checked]:border-orange-400 has-[:checked]:bg-orange-50 has-[:checked]:ring-1 has-[:checked]:ring-orange-400">
                                            <input type="radio" name="payment_method_choice" value="Tunai" class="h-4 w-4 text-orange-600 accent-orange-600" <?php echo e(old('payment_method', 'Tunai') === 'Tunai' ? 'checked' : ''); ?>>
                                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700 shrink-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01M18 12h.01"/></svg>
                                            </span>
                                            <span class="flex-1">
                                                <span class="block text-sm font-semibold text-stone-800">Tunai</span>
                                                <span class="block text-xs text-stone-500">Bayar langsung di kasir</span>
                                            </span>
                                        </label>
                                        <label class="payment-option flex items-center gap-3 p-3.5 rounded-xl border border-stone-200 cursor-pointer hover:border-orange-200 hover:bg-orange-50/40 transition has-[:checked]:border-orange-400 has-[:checked]:bg-orange-50 has-[:checked]:ring-1 has-[:checked]:ring-orange-400">
                                            <input type="radio" name="payment_method_choice" value="QRIS" class="h-4 w-4 text-orange-600 accent-orange-600" <?php echo e(old('payment_method') === 'QRIS' ? 'checked' : ''); ?>>
                                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-sky-100 text-sky-700 shrink-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM17 17h4v4h-4zM21 14v1M14 21h1"/></svg>
                                            </span>
                                            <span class="flex-1">
                                                <span class="block text-sm font-semibold text-stone-800">QRIS</span>
                                                <span class="block text-xs text-stone-500">Scan & bayar pakai e-wallet / m-banking</span>
                                            </span>
                                        </label>
                                        <label class="payment-option flex items-center gap-3 p-3.5 rounded-xl border border-stone-200 cursor-pointer hover:border-orange-200 hover:bg-orange-50/40 transition has-[:checked]:border-orange-400 has-[:checked]:bg-orange-50 has-[:checked]:ring-1 has-[:checked]:ring-orange-400">
                                            <input type="radio" name="payment_method_choice" value="Transfer Bank" class="h-4 w-4 text-orange-600 accent-orange-600" <?php echo e(old('payment_method') === 'Transfer Bank' ? 'checked' : ''); ?>>
                                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-violet-100 text-violet-700 shrink-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10l9-7 9 7"/><path d="M4 10h16v9H4z"/><path d="M8 14v3M12 14v3M16 14v3"/></svg>
                                            </span>
                                            <span class="flex-1">
                                                <span class="block text-sm font-semibold text-stone-800">Transfer Bank</span>
                                                <span class="block text-xs text-stone-500">Transfer ke rekening warung</span>
                                            </span>
                                        </label>
                                    </div>
                                    <?php $__errorArgs = ['payment_method'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-2 text-xs text-rose-600"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="mt-6 flex flex-col-reverse sm:flex-row gap-2.5">
                                    <button type="button" id="cancel-checkout-modal" class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-stone-200 text-sm font-semibold text-stone-700 hover:bg-stone-50 transition">
                                        Batal
                                    </button>
                                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-orange-600 text-white text-sm font-semibold hover:bg-orange-700 shadow-sm shadow-orange-200 transition">
                                        Konfirmasi & Kirim
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                    <p class="mt-3 text-[11px] text-stone-400 text-center leading-relaxed">Pesanan akan langsung dikirim ke dapur setelah dikonfirmasi.</p>

                    <script>
                        (function () {
                            const modal = document.getElementById('checkout-modal');
                            const openBtn = document.getElementById('open-checkout-modal');
                            const closeBtn = document.getElementById('close-checkout-modal');
                            const cancelBtn = document.getElementById('cancel-checkout-modal');
                            const backdrop = document.getElementById('checkout-backdrop');
                            const form = document.getElementById('checkout-form');
                            const hiddenInput = document.getElementById('payment_method_input');

                            function openModal() {
                                modal.classList.remove('hidden');
                                modal.classList.add('flex');
                            }
                            function closeModal() {
                                modal.classList.add('hidden');
                                modal.classList.remove('flex');
                            }

                            openBtn?.addEventListener('click', openModal);
                            closeBtn?.addEventListener('click', closeModal);
                            cancelBtn?.addEventListener('click', closeModal);
                            backdrop?.addEventListener('click', closeModal);
                            document.addEventListener('keydown', (e) => {
                                if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
                            });

                            form?.addEventListener('submit', () => {
                                const checked = form.querySelector('input[name="payment_method_choice"]:checked');
                                if (checked) hiddenInput.value = checked.value;
                            });

                            <?php if($errors->has('payment_method')): ?>
                                openModal();
                            <?php endif; ?>
                        })();
                    </script>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\uland\Herd\tugasuas\resources\views/umkm/cart.blade.php ENDPATH**/ ?>