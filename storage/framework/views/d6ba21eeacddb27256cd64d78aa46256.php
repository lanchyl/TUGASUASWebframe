

<?php $__env->startSection('title', 'Keranjang Pesanan'); ?>

<?php $__env->startSection('content'); ?>
    <h1 class="text-2xl font-bold mb-4">Keranjang Pesanan</h1>

    <?php if(session('success')): ?>
        <div class="mb-4 px-4 py-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if(empty($cart)): ?>
        <div class="bg-white rounded-xl border border-stone-200 p-6 text-center text-stone-600">
            Keranjang masih kosong. <a href="<?php echo e(route('menu.show', 'A01')); ?>" class="text-orange-600 underline">Pilih menu dulu</a>.
        </div>
    <?php else: ?>
        <div class="bg-white rounded-xl border border-stone-200 overflow-hidden mb-3">
            <table class="w-full text-sm">
                <thead class="bg-stone-50 border-b border-stone-200 text-left">
                    <tr>
                        <th class="p-3">Menu</th>
                        <th class="p-3">Catatan</th>
                        <th class="p-3">Qty</th>
                        <th class="p-3 text-right">Subtotal</th>
                        <th class="p-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="border-b border-stone-100 align-top">
                            <td class="p-3 font-medium"><?php echo e($item['name']); ?></td>
                            <td class="p-3 text-stone-500"><?php echo e($item['note'] ?: '-'); ?></td>
                            <td class="p-3"><?php echo e($item['qty']); ?></td>
                            <td class="p-3 text-right">Rp <?php echo e(number_format($item['price'] * $item['qty'], 0, ',', '.')); ?></td>
                            <td class="p-3 text-right">
                                <div class="inline-flex items-start gap-2">
                                    <details class="text-left">
                                        <summary class="cursor-pointer px-2.5 py-1 rounded-lg border border-stone-300 text-xs hover:bg-stone-50">
                                            Edit
                                        </summary>
                                        <form action="<?php echo e(route('cart.update', $key)); ?>" method="POST" class="mt-2 p-3 bg-stone-50 border border-stone-200 rounded-lg space-y-2 w-64">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>

                                            <label class="block text-[11px] text-stone-600">Menu</label>
                                            <select name="menu_id" class="w-full border border-stone-300 rounded px-2 py-1 text-xs bg-white">
                                                <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php ($avail = $m['available'] ?? true); ?>
                                                    <option value="<?php echo e($m['id']); ?>"
                                                        <?php if((int) ($item['id'] ?? 0) === (int) $m['id']): echo 'selected'; endif; ?>
                                                        <?php if(!$avail): echo 'disabled'; endif; ?>>
                                                        <?php echo e($m['name']); ?> (Rp <?php echo e(number_format($m['price'], 0, ',', '.')); ?>)<?php echo e($avail ? '' : ' - Habis'); ?>

                                                    </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>

                                            <label class="block text-[11px] text-stone-600">Qty</label>
                                            <input type="number" name="qty" value="<?php echo e($item['qty']); ?>" min="1" max="50" required
                                                   class="w-full border border-stone-300 rounded px-2 py-1 text-xs bg-white">

                                            <label class="block text-[11px] text-stone-600">Catatan</label>
                                            <input type="text" name="note" value="<?php echo e($item['note'] ?? ''); ?>" placeholder="Catatan (misal: pedas)"
                                                   class="w-full border border-stone-300 rounded px-2 py-1 text-xs bg-white">

                                            <button type="submit" class="w-full bg-orange-600 text-white rounded py-1 text-xs font-medium hover:bg-orange-700">
                                                Simpan
                                            </button>
                                        </form>
                                    </details>

                                    <form action="<?php echo e(route('cart.remove', $key)); ?>" method="POST" class="inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 text-xs hover:bg-rose-100">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        <div class="flex items-center justify-end mb-4">
            <form action="<?php echo e(route('cart.clear')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="text-xs text-rose-600 hover:underline">
                    Kosongkan Keranjang
                </button>
            </form>
        </div>

        <form action="<?php echo e(route('checkout.store')); ?>" method="POST" class="bg-white rounded-xl border border-stone-200 p-4 flex flex-wrap items-center justify-between gap-4">
            <?php echo csrf_field(); ?>
            <div class="flex items-center gap-4">
                <div class="text-lg font-bold">Total: Rp <?php echo e(number_format($total, 0, ',', '.')); ?></div>
                <button type="submit" class="px-4 py-2 rounded-lg bg-orange-600 text-white font-medium hover:bg-orange-700">
                Pesan
                </button>
            </div>
        </form>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\uland\Herd\tugasuas\resources\views/umkm/cart.blade.php ENDPATH**/ ?>