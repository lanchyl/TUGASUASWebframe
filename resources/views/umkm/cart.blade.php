@extends('layouts.app')

@section('title', 'Keranjang Pesanan')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Keranjang Pesanan</h1>

    @if(session('success'))
        <div class="mb-4 px-4 py-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(empty($cart))
        <div class="bg-white rounded-xl border border-stone-200 p-6 text-center text-stone-600">
            Keranjang masih kosong. <a href="{{ route('menu.show', 'A01') }}" class="text-orange-600 underline">Pilih menu dulu</a>.
        </div>
    @else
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
                    @foreach($cart as $key => $item)
                        <tr class="border-b border-stone-100 align-top">
                            <td class="p-3 font-medium">{{ $item['name'] }}</td>
                            <td class="p-3 text-stone-500">{{ $item['note'] ?: '-' }}</td>
                            <td class="p-3">{{ $item['qty'] }}</td>
                            <td class="p-3 text-right">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</td>
                            <td class="p-3 text-right">
                                <div class="inline-flex items-start gap-2">
                                    <details class="text-left">
                                        <summary class="cursor-pointer px-2.5 py-1 rounded-lg border border-stone-300 text-xs hover:bg-stone-50">
                                            Edit
                                        </summary>
                                        <form action="{{ route('cart.update', $key) }}" method="POST" class="mt-2 p-3 bg-stone-50 border border-stone-200 rounded-lg space-y-2 w-64">
                                            @csrf
                                            @method('PATCH')

                                            <label class="block text-[11px] text-stone-600">Menu</label>
                                            <select name="menu_id" class="w-full border border-stone-300 rounded px-2 py-1 text-xs bg-white">
                                                @foreach($menus as $m)
                                                    @php($avail = $m['available'] ?? true)
                                                    <option value="{{ $m['id'] }}"
                                                        @selected((int) ($item['id'] ?? 0) === (int) $m['id'])
                                                        @disabled(!$avail)>
                                                        {{ $m['name'] }} (Rp {{ number_format($m['price'], 0, ',', '.') }}){{ $avail ? '' : ' - Habis' }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <label class="block text-[11px] text-stone-600">Qty</label>
                                            <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" max="50" required
                                                   class="w-full border border-stone-300 rounded px-2 py-1 text-xs bg-white">

                                            <label class="block text-[11px] text-stone-600">Catatan</label>
                                            <input type="text" name="note" value="{{ $item['note'] ?? '' }}" placeholder="Catatan (misal: pedas)"
                                                   class="w-full border border-stone-300 rounded px-2 py-1 text-xs bg-white">

                                            <button type="submit" class="w-full bg-orange-600 text-white rounded py-1 text-xs font-medium hover:bg-orange-700">
                                                Simpan
                                            </button>
                                        </form>
                                    </details>

                                    <form action="{{ route('cart.remove', $key) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 text-xs hover:bg-rose-100">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex items-center justify-end mb-4">
            <form action="{{ route('cart.clear') }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-xs text-rose-600 hover:underline">
                    Kosongkan Keranjang
                </button>
            </form>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" class="bg-white rounded-xl border border-stone-200 p-4 flex flex-wrap items-center justify-between gap-4">
            @csrf
            <div class="flex items-center gap-4">
                <div class="text-lg font-bold">Total: Rp {{ number_format($total, 0, ',', '.') }}</div>
                <button type="submit" class="px-4 py-2 rounded-lg bg-orange-600 text-white font-medium hover:bg-orange-700">
                Pesan
                </button>
            </div>
        </form>
    @endif
@endsection
