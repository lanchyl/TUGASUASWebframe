<?php $__env->startSection('title', 'Invoice ' . $order['code']); ?>

<?php $__env->startSection('content'); ?>
    <div class="bg-gradient-to-b from-orange-50 to-stone-50 border-b border-orange-100/60">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 py-8">
            <p class="text-sm font-semibold text-orange-600 mb-1">Pesanan diterima</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 tracking-tight">Invoice Pesanan</h1>
            <p class="text-stone-500 text-sm mt-1">Simpan bukti pesanan ini dan tunjukkan ke kasir jika diperlukan.</p>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 py-8">
        <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
            <div class="p-5 sm:p-7 border-b border-stone-100 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-orange-600 text-white shadow-sm shadow-orange-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></svg>
                    </span>
                    <div>
                        <p class="font-extrabold text-stone-900 text-lg leading-tight">Warung Makan</p>
                        <p class="text-sm text-stone-500">Terima kasih atas pesananmu</p>
                    </div>
                </div>
                <div class="sm:text-right">
                    <p class="text-xs uppercase tracking-wide text-stone-400 font-semibold">Kode Pesanan</p>
                    <p class="text-xl font-extrabold text-stone-900 tracking-tight"><?php echo e($order['code']); ?></p>
                    <span class="inline-flex mt-2 items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-xs font-semibold">
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                        <?php echo e(ucfirst($order['status'] ?? 'pending')); ?>

                    </span>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-5 sm:p-7 bg-stone-50/70 border-b border-stone-100 text-sm">
                <div>
                    <p class="text-stone-500 text-xs uppercase tracking-wide font-semibold">Tanggal</p>
                    <p class="mt-1 font-medium text-stone-900"><?php echo e($order['created_at'] ?? '-'); ?></p>
                </div>
                <div>
                    <p class="text-stone-500 text-xs uppercase tracking-wide font-semibold">Meja</p>
                    <p class="mt-1 font-medium text-stone-900"><?php echo e($order['table'] ?? 'A01'); ?></p>
                </div>
                <div>
                    <p class="text-stone-500 text-xs uppercase tracking-wide font-semibold">Metode Bayar</p>
                    <p class="mt-1 font-medium text-stone-900"><?php echo e($order['payment_method'] ?? '-'); ?></p>
                </div>
                <div>
                    <p class="text-stone-500 text-xs uppercase tracking-wide font-semibold">Jumlah Item</p>
                    <p class="mt-1 font-medium text-stone-900"><?php echo e($order['items_count'] ?? 0); ?> item</p>
                </div>
            </div>

            <div class="p-5 sm:p-7">
                <h2 class="text-sm font-bold text-stone-900 mb-4">Rincian Pesanan</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-stone-200 text-left text-stone-500">
                                <th class="pb-3 pr-4 font-semibold">Menu</th>
                                <th class="pb-3 pr-4 font-semibold text-center">Qty</th>
                                <th class="pb-3 pr-4 font-semibold text-right">Harga</th>
                                <th class="pb-3 font-semibold text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            <?php $__currentLoopData = ($order['items'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="py-3 pr-4">
                                        <p class="font-medium text-stone-900"><?php echo e($item['name'] ?? '-'); ?></p>
                                        <?php if(!empty($item['note'])): ?>
                                            <p class="text-xs text-stone-500 mt-0.5">Catatan: <?php echo e($item['note']); ?></p>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3 pr-4 text-center text-stone-700"><?php echo e($item['qty'] ?? 0); ?></td>
                                    <td class="py-3 pr-4 text-right text-stone-700 whitespace-nowrap">Rp <?php echo e(number_format($item['price'] ?? 0, 0, ',', '.')); ?></td>
                                    <td class="py-3 text-right font-medium text-stone-900 whitespace-nowrap">Rp <?php echo e(number_format(($item['price'] ?? 0) * ($item['qty'] ?? 0), 0, ',', '.')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-5 border-t border-stone-200 pt-4 flex flex-col items-end gap-2">
                    <div class="w-full sm:w-72 space-y-2 text-sm">
                        <div class="flex items-center justify-between text-stone-600">
                            <span>Subtotal</span>
                            <span>Rp <?php echo e(number_format($order['total'] ?? 0, 0, ',', '.')); ?></span>
                        </div>
                        <div class="flex items-center justify-between font-bold text-base text-stone-900 pt-2 border-t border-dashed border-stone-200">
                            <span>Total</span>
                            <span class="text-orange-600">Rp <?php echo e(number_format($order['total'] ?? 0, 0, ',', '.')); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <?php if(($order['payment_method'] ?? '') === 'QRIS'): ?>
                <div class="p-5 sm:p-7 border-t border-stone-100 bg-stone-50/60">
                    <div class="max-w-sm mx-auto text-center">
                        <h3 class="text-base font-bold text-stone-900">Pembayaran QRIS</h3>
                        <p class="text-sm text-stone-500 mt-1">Scan kode QR di bawah ini untuk menyelesaikan pembayaran.</p>
                        <div class="mt-4 inline-block bg-white p-4 rounded-2xl border border-stone-200 shadow-sm">
                            <?php
                                $qrisPayload = 'WARUNG-MAKAN|'.$order['code'].'|'.($order['total'] ?? 0);
                                $qrisUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&margin=10&data='.urlencode($qrisPayload);
                            ?>
                            <img src="<?php echo e($qrisUrl); ?>" alt="QRIS Pembayaran <?php echo e($order['code']); ?>" class="w-52 h-52 object-contain">
                        </div>
                        <p class="mt-3 text-sm font-semibold text-stone-800">Total: Rp <?php echo e(number_format($order['total'] ?? 0, 0, ',', '.')); ?></p>
                        <p class="text-xs text-stone-500 mt-1">Mendukung GoPay, OVO, DANA, ShopeePay, dan m-banking.</p>
                    </div>
                </div>
            <?php else: ?>
                <div class="p-5 sm:p-7 border-t border-stone-100 bg-emerald-50/50">
                    <div class="flex items-start gap-3 max-w-xl">
                        <div class="h-10 w-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01M18 12h.01"/></svg>
                        </div>
                        <div>
                            <p class="font-semibold text-stone-900">Pembayaran Tunai</p>
                            <p class="text-sm text-stone-600 mt-0.5">Silakan lakukan pembayaran sebesar <span class="font-semibold text-stone-900">Rp <?php echo e(number_format($order['total'] ?? 0, 0, ',', '.')); ?></span> di kasir dengan menunjukkan kode pesanan ini.</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-6">
            <a href="<?php echo e(route('menu.show', $order['table'] ?? 'A01')); ?>" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-orange-600 text-white font-semibold hover:bg-orange-700 shadow-sm shadow-orange-200 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Kembali ke Menu
            </a>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\uland\Herd\tugasuas\resources\views/umkm/invoice.blade.php ENDPATH**/ ?>