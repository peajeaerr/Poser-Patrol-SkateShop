@extends('welcome')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <h1 class="text-3xl font-black uppercase text-red-600 border-b border-zinc-800 pb-2">Keranjang Belanja</h1>

    @if(session('cart') && count(session('cart')) > 0)
        <div class="bg-zinc-900 border border-zinc-800 rounded p-6 overflow-x-auto">
            <table class="w-full text-left text-sm text-zinc-300">
                <thead class="text-xs uppercase bg-zinc-950 text-zinc-400 border-b border-zinc-800">
                    <tr>
                        <th class="p-3">Produk</th>
                        <th class="p-3">Harga</th>
                        <th class="p-3">Jumlah</th>
                        <th class="p-3">Subtotal</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800">
                    @php \$total = 0; @endphp
                    @foreach(session('cart') as $id =>$details)
                        @php \$subtotal = $details['price'] *$details['quantity']; $total +=$subtotal; @endphp
                        <tr>
                            <td class="p-3 font-bold text-white flex items-center gap-3">
                                @if(isset(\$details['image']))
                                    <img src="{{ asset('storage/' . \$details['image']) }}" class="w-12 h-12 object-cover rounded border border-zinc-700">
                                @endif
                                <div>
                                    <span>{{ \$details['name'] }}</span>
                                    <span class="block text-xs text-zinc-500 font-normal">{{ \$details['brand'] ?? 'Poser Patrol' }}</span>
                                </div>
                            </td>
                            <td class="p-3">Rp {{ number_format(\$details['price'], 0, ',', '.') }}</td>
                            <td class="p-3">
                                <!-- Form Update Kuantitas -->
                                <form action="{{ route('cart.update') }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ \$id }}">
                                    <input type="number" name="quantity" value="{{ \$details['quantity'] }}" min="1" class="w-16 bg-zinc-950 border border-zinc-700 text-white text-xs p-1.5 rounded text-center">
                                    <button type="submit" class="bg-zinc-800 hover:bg-zinc-700 text-zinc-200 text-xs px-2 py-1.5 rounded transition">Update</button>
                                </form>
                            </td>
                            <td class="p-3 text-red-500 font-bold">Rp {{ number_format(\$subtotal, 0, ',', '.') }}</td>
                            <td class="p-3 text-center">
                                <!-- Form Hapus Produk -->
                                <form action="{{ route('cart.remove') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ \$id }}">
                                    <button type="submit" class="bg-red-600/20 text-red-500 hover:bg-red-600 hover:text-white text-xs px-2.5 py-1.5 rounded transition font-bold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-6 border-t border-zinc-800 pt-4 flex flex-col md:flex-row justify-between items-center gap-4">
                <a href="{{ route('products.index') }}" class="text-xs font-bold uppercase text-zinc-400 hover:text-white transition">← Lanjut Belanja</a>
                
                <div class="flex items-center gap-6">
                    <div class="text-right">
                        <span class="text-xs text-zinc-400 block uppercase font-bold">Total Pembayaran:</span>
                        <span class="text-2xl font-black text-red-600">Rp {{ number_format(\$total, 0, ',', '.') }}</span>
                    </div>
                    <a href="{{ route('checkout') }}" class="bg-red-600 hover:bg-red-700 text-white font-bold uppercase px-6 py-3 rounded tracking-wider text-sm transition">Lanjut ke Checkout →</a>
                </div>
            </div>
        </div>
    @else
        <div class="bg-zinc-900 border border-zinc-800 p-12 text-center rounded space-y-4">
            <p class="text-zinc-500 font-bold uppercase">Keranjang belanjaan kamu masih kosong.</p>
            <a href="{{ route('products.index') }}" class="inline-block bg-red-600 hover:bg-red-700 text-white text-xs font-bold uppercase px-6 py-2.5 rounded transition">Mulai Belanja</a>
        </div>
    @endif
</div>
@endsection