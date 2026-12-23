<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Warung Sudut'); ?> - Warung Sudut</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                    colors: {
                        brand: { 50:'#fff7ed',100:'#ffedd5',200:'#fed7aa',500:'#f97316',600:'#ea580c',700:'#c2410c' }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
        .hero-pattern {
            background-color: #431407;
            background-image: radial-gradient(rgba(251,146,60,.18) 1px, transparent 1px), radial-gradient(rgba(251,146,60,.10) 1px, transparent 1px);
            background-size: 28px 28px, 14px 14px;
            background-position: 0 0, 14px 14px;
        }
    </style>
</head>
<body class="bg-stone-50 text-stone-800 min-h-screen antialiased">
    <nav class="bg-white/90 backdrop-blur border-b border-stone-200/80 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-3">
            <a href="<?php echo e(route('menu.show', 'A01')); ?>" class="flex items-center gap-2.5 group">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-orange-600 text-white shadow-sm shadow-orange-200 group-hover:bg-orange-700 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></svg>
                </span>
                <div class="leading-tight">
                    <span class="block font-extrabold text-lg tracking-tight text-stone-900">Warung <span class="text-orange-600">Sudut</span></span>
                    <span class="block text-[11px] text-stone-500 -mt-0.5">Rasa rumahan, harga bersahabat</span>
                </div>
            </a>
            <div class="flex items-center gap-2 text-sm">
                <a href="<?php echo e(route('menu.show', 'A01')); ?>" class="px-3 py-2 rounded-lg font-medium text-stone-600 hover:text-orange-600 hover:bg-orange-50 transition">Menu</a>
                <?php ($cartCountNav = collect(session('cart', []))->sum('qty')); ?>
                <a href="<?php echo e(route('cart.index')); ?>" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-orange-600 text-white font-semibold hover:bg-orange-700 shadow-sm shadow-orange-200 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                    <span>Keranjang</span>
                    <span class="inline-flex items-center justify-center min-w-[1.25rem] h-5 px-1.5 rounded-full bg-white/20 text-xs font-bold"><?php echo e($cartCountNav); ?></span>
                </a>
            </div>
        </div>
    </nav>

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <?php if(session('success')): ?>
        <div id="success-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4" aria-modal="true" role="dialog">
            <div id="success-modal-backdrop" class="absolute inset-0 bg-stone-900/50 backdrop-blur-[2px]"></div>
            <div class="relative w-full max-w-md rounded-2xl bg-white shadow-2xl border border-stone-200 p-6 sm:p-7 text-center transform transition-all">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
                <h3 class="text-lg font-extrabold text-stone-900">Berhasil!</h3>
                <p class="mt-2 text-sm text-stone-600 leading-relaxed"><?php echo e(session('success')); ?></p>
                <button type="button" id="success-modal-close" class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-orange-700 shadow-sm shadow-orange-200 transition">
                    Oke, lanjut
                </button>
            </div>
        </div>
        <script>
            (function () {
                const modal = document.getElementById('success-modal');
                const close = () => modal && modal.remove();
                document.getElementById('success-modal-close')?.addEventListener('click', close);
                document.getElementById('success-modal-backdrop')?.addEventListener('click', close);
                document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
                setTimeout(close, 3500);
            })();
        </script>
    <?php endif; ?>

    <footer class="border-t border-stone-200 bg-white mt-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-sm text-stone-500">
            <div class="flex items-center gap-2">
                <span class="font-semibold text-stone-700">Warung Sudut</span>
                <span class="text-stone-300">&bull;</span>
                <span>Lezat, hangat, dan bikin nagih.</span>
            </div>
            <p>&copy; <?php echo e(date('Y')); ?> Warung Sudut. Dibuat dengan sepenuh hati.</p>
        </div>
    </footer>
</body>
</html>
<?php /**PATH C:\Users\uland\Herd\tugasuas\resources\views/layouts/app.blade.php ENDPATH**/ ?>