<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Warung Makan')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-100 text-stone-800 min-h-screen">
    <nav class="bg-white border-b border-stone-200 sticky top-0 z-10">
        <div class="max-w-5xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('menu.show', 'A01') }}" class="font-bold text-lg text-orange-600">
                Warung Makan
            </a>
            <div class="flex flex-wrap items-center gap-2 text-sm">
                <a href="{{ route('menu.show', 'A01') }}" class="px-3 py-1.5 rounded-lg hover:bg-stone-100">Menu</a>
                <a href="{{ route('cart.index') }}" class="px-3 py-1.5 rounded-lg hover:bg-stone-100">
                    Keranjang ({{ count(session('cart', [])) }})
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 py-6">
        @if(session('success'))
            <div class="mb-4 p-3 rounded-lg bg-emerald-100 text-emerald-800 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
