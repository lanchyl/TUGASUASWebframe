<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UmkmPreviewController extends Controller
{
    private function defaultMenus(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Nasi Goreng Spesial',
                'category' => 'Makanan',
                'price' => 18000,
                'available' => true,
                'description' => 'Nasi goreng harum dengan bumbu rempah pilihan, disajikan dengan telur mata sapi, acar segar, dan kerupuk renyah.',
                'image' => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'id' => 2,
                'name' => 'Ayam Geprek Sambal Bawang',
                'category' => 'Makanan',
                'price' => 20000,
                'available' => true,
                'description' => 'Ayam goreng tepung super renyah digeprek dengan sambal bawang pedas nampol, lengkap dengan lalapan dan nasi hangat.',
                'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQSZPBrhkzYrJhtI8ZrjqMGbBlW3h7OHC15gJ22GXCFq_fSnKFMzYu-ljY&s=10',
            ],
            [
                'id' => 3,
                'name' => 'Mie Goreng Jawa',
                'category' => 'Makanan',
                'price' => 16000,
                'available' => false,
                'description' => 'Mie goreng gaya Jawa dengan kecap manis gurih, sayuran segar, dan potongan ayam suwir yang lezat.',
                'image' => 'https://images.unsplash.com/photo-1612929633738-8fe44f7ec841?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'id' => 4,
                'name' => 'Es Teh Manis Segar',
                'category' => 'Minuman',
                'price' => 6000,
                'available' => true,
                'description' => 'Teh melati pilihan diseduh segar dengan manis pas, disajikan dingin dengan es batu yang menyegarkan.',
                'image' => 'https://images.unsplash.com/photo-1499638673689-79a0b5115d87?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'id' => 5,
                'name' => 'Es Jeruk Segar',
                'category' => 'Minuman',
                'price' => 8000,
                'available' => true,
                'description' => 'Jeruk nipis pilihan diseduh segar dengan manis pas, disajikan dingin dengan es batu yang menyegarkan.',
                'image' => 'https://www.cookmeindonesian.com/wp-content/uploads/2021/09/es-jeruk-final2.jpg',
            ],
            [
                'id' => 6,
                'name' => 'Es Kelapa Muda',
                'category' => 'Minuman',
                'price' => 7000,
                'available' => true,
                'description' => 'Kelapa muda pilihan diseduh segar dengan manis pas, disajikan dingin dengan es batu yang menyegarkan.',
                'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRfRxfbPvLz-vs-XTNKql-p6N6NP9n-36HDKH6XH-I7lhKz_ew-OcGixRH2&s=10',
            ],
            [
                'id' => 7,
                'name' => 'Es Matcha Latte',
                'category' => 'Minuman',
                'price' => 25000,
                'available' => true,
                'description' => 'Matcha latte pilihan diseduh segar dengan manis pas, disajikan dingin dengan es batu yang menyegarkan.',
                'image' => 'https://iswari.s3.eu-west-3.amazonaws.com/blog/wxzaur-.jpg',
            ],
        ];
    }

    private function getMenus(): array
    {
        return $this->defaultMenus();
    }

    public function showMenu(string $table = 'A01')
    {
        $menus = $this->getMenus();
        $cart = session('cart', []);
        $cartCount = collect($cart)->sum('qty');

        return view('umkm.menu', [
            'menus' => $menus,
            'table' => $table,
            'cartCount' => $cartCount,
        ]);
    }

    public function addToCart(Request $request)
    {
        $id = (int) $request->input('menu_id');
        $qty = max(0, (int) $request->input('qty', 0));
        if ($qty < 1) {
            return back()->with('success', 'Jumlah pesanan minimal 1.');
        }
        $menus = collect($this->getMenus())->keyBy('id');

        if (! $menus->has($id)) {
            return back()->with('success', 'Menu tidak ditemukan.');
        }

        $menu = $menus->get($id);
        if (! ($menu['available'] ?? true)) {
            return back()->with('success', $menu['name'].' sedang habis.');
        }

        $cart = session('cart', []);
        $note = trim((string) $request->input('note', ''));

        if (isset($cart[$id])) {
            $cart[$id]['qty'] += $qty;
            if ($note !== '') {
                $cart[$id]['note'] = $note;
            }
        } else {
            $cart[$id] = [
                'id' => $menu['id'],
                'name' => $menu['name'],
                'price' => $menu['price'],
                'qty' => $qty,
                'note' => $note,
                'image' => $menu['image'] ?? null,
            ];
        }

        session(['cart' => $cart]);

        return back()->with('success', $menu['name'].' ('.$qty.'x) ditambahkan ke keranjang.');
    }

    public function checkout(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return back()->with('success', 'Keranjang masih kosong.');
        }

        $data = $request->validate([
            'payment_method' => ['required', 'string', 'in:Tunai,QRIS'],
        ]);

        $orders = session('orders', $this->defaultOrders());
        $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['qty']);
        $code = 'ORD-'.now()->format('ymdHis').'-'.rand(10, 99);

        $order = [
            'code' => $code,
            'items' => array_values($cart),
            'items_count' => collect($cart)->sum('qty'),
            'total' => $total,
            'status' => 'pending',
            'payment_method' => $data['payment_method'],
            'table' => session('table', 'A01'),
            'created_at' => now()->format('d M Y, H:i'),
        ];

        $orders[] = $order;
        session(['orders' => $orders, 'last_order' => $order]);
        session()->forget('cart');

        return redirect()->route('invoice.show', $code);
    }

    public function invoice(string $code)
    {
        $last = session('last_order');
        if (is_array($last) && ($last['code'] ?? null) === $code) {
            $order = $last;
        } else {
            $orders = session('orders', $this->defaultOrders());
            $order = collect($orders)->firstWhere('code', $code);
        }

        abort_unless(is_array($order), 404);

        return view('umkm.invoice', compact('order'));
    }

    public function kasir()
    {
        $orders = session('orders', $this->defaultOrders());

        return view('umkm.kasir', compact('orders'));
    }

    public function updateStatus(Request $request, int $index)
    {
        $orders = session('orders', $this->defaultOrders());
        if (isset($orders[$index])) {
            $orders[$index]['status'] = $request->input('status', 'diproses');
            session(['orders' => $orders]);
        }

        return back()->with('success', 'Status pesanan diperbarui.');
    }

    public function rekap()
    {
        $orders = session('orders', $this->defaultOrders());
        $completed = collect($orders)->where('status', 'selesai');
        $omzet = $completed->sum('total');

        return view('umkm.rekap', [
            'orders' => $orders,
            'completedCount' => $completed->count(),
            'omzet' => $omzet,
        ]);
    }

    public function updateDummyMenu(Request $request, int $index)
    {
        $menus = $this->getMenus();

        if (! isset($menus[$index])) {
            return back()->with('success', 'Menu tidak ditemukan.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:50'],
            'price' => ['required', 'integer', 'min:0'],
            'available' => ['nullable', 'boolean'],
        ]);

        $menus[$index]['name'] = $data['name'];
        $menus[$index]['category'] = $data['category'];
        $menus[$index]['price'] = $data['price'];
        $menus[$index]['available'] = $request->boolean('available');

        session(['admin_menus' => array_values($menus)]);

        return back()->with('success', 'Menu berhasil diperbarui.');
    }

    private function defaultOrders(): array
    {
        return [
            ['code' => 'ORD-101', 'items_count' => 2, 'total' => 40000, 'status' => 'selesai'],
            ['code' => 'ORD-102', 'items_count' => 1, 'total' => 22000, 'status' => 'diproses'],
            ['code' => 'ORD-103', 'items_count' => 3, 'total' => 48000, 'status' => 'pending'],
        ];
    }

    public function removeFromCart(string $id)
    {
        $cart = session('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session(['cart' => $cart]);
        }

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function clearCart()
    {
        session()->forget('cart');

        return back()->with('success', 'Keranjang dikosongkan.');
    }

    public function cart()
    {
        $cart = session('cart', []);
        $menus = $this->getMenus();
        $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['qty']);

        return view('umkm.cart', compact('cart', 'menus', 'total'));
    }

    public function updateCartItem(Request $request, string $id)
    {
        $cart = session('cart', []);

        if (! isset($cart[$id])) {
            return back()->with('success', 'Item tidak ditemukan di keranjang.');
        }

        $data = $request->validate([
            'menu_id' => ['required', 'integer'],
            'qty' => ['required', 'integer', 'min:1', 'max:50'],
            'note' => ['nullable', 'string', 'max:150'],
        ]);

        $menus = collect($this->getMenus())->keyBy('id');
        if (! $menus->has($data['menu_id'])) {
            return back()->with('success', 'Menu tidak ditemukan.');
        }

        $selectedMenu = $menus->get($data['menu_id']);
        if (! ($selectedMenu['available'] ?? true)) {
            return back()->with('success', $selectedMenu['name'].' sedang habis.');
        }

        $cart[$id]['id'] = $selectedMenu['id'];
        $cart[$id]['name'] = $selectedMenu['name'];
        $cart[$id]['price'] = $selectedMenu['price'];
        $cart[$id]['qty'] = $data['qty'];
        $cart[$id]['note'] = trim((string) ($data['note'] ?? ''));
        $cart[$id]['image'] = $selectedMenu['image'] ?? ($cart[$id]['image'] ?? null);

        session(['cart' => $cart]);

        return back()->with('success', 'Pesanan di keranjang diperbarui.');
    }
}
