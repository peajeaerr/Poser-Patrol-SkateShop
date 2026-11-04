@extends('welcome')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <h1 class="text-3xl font-black uppercase text-red-600 border-b border-zinc-800 pb-2">Formulir Checkout</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Form Data Pengiriman -->
        <div class="md:col-span-2">
            <form action="{{ route('checkout.process') }}" method="POST" class="bg-zinc-900 border border-zinc-800 rounded p-6 space-y-4">
                @csrf
                
                <h2 class="text-sm font-bold uppercase text-zinc-300 border-b border-zinc-800 pb-2">Informasi Pengiriman</h2>

                <div>
                    <label class="block text-xs font-bold uppercase text-zinc-400 mb-1">Nama Penerima</label>
                    <input type="text" name="shipping_name" value="{{ old('shipping_name', Auth::user()->name) }}" required class="w-full bg-zinc-950 border border-zinc-800 text-white text-sm p-2.5 rounded focus:border-red-600 focus:outline-none">
                    @error('shipping_name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-zinc-400 mb-1">Nomor HP / WhatsApp</label>
                    <input type="text" name="shipping_phone" value="{{ old('shipping_phone') }}" placeholder="08xxxxxxxxxx" required class="w-full bg-zinc-950 border border-zinc-800 text-white text-sm p-2.5 rounded focus:border-red-600 focus:outline-none">
                    @error('shipping_phone') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-zinc-400 mb-1">Alamat Lengkap Pengiriman</label>
                    <textarea name="shipping_address" rows="3" required placeholder="Jalan, No. Rumah, Kecamatan, Kota, Kode Pos" class="w-full bg-zinc-950 border border-zinc-800 text-white text-sm p-2.5 rounded focus:border-red-600 focus:outline-none">{{ old('shipping_address') }}</textarea>
                    @error('shipping_address') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-zinc-400 mb-1">Metode Pembayaran</label>
                    <select name="payment_method" required class="w-full bg-zinc-950 border border-zinc-800 text-white text-sm p-2.5 rounded focus:border-red-600 focus:outline-none">
                        <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                        <option value="QRIS / e-Wallet">QRIS / e-Wallet (Gopay/OVO/Dana)</option>
                        <option value="COD">COD (Bayar di Tempat)</option>
                    </select>
                    @error('payment_method') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold uppercase py-3 rounded text-xs tracking-wider transition">
                        Konfirmasi & Buat Pesanan
                    </button>
                </div>
            </form>
        </div>

        <!-- Ringkasan Belanja -->
        <div class="bg-zinc-900 border border-zinc-800 rounded p-6 h-fit space-y-4">
            <h2 class="text-sm font-bold uppercase text-zinc-300 border-b border-zinc-800 pb-2">Ringkasan Pesanan</h2>
            
            <div class="space-y-3 divide-y divide-zinc-800">
                @php $total = 0; @endphp
                @foreach($cart as $item)
                    @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp
                    <div class="pt-3 flex justify-between text-xs">
                        <div>
                            <span class="font-bold text-white block">{{ $item['name'] }}</span>
                            <span class="text-zinc-500">{{ $item['quantity'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                        </div>
                        <span class="font-bold text-red-500">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="border-t border-zinc-800 pt-3 flex justify-between items-center">
                <span class="text-xs font-bold uppercase text-zinc-400">Total Pembayaran:</span>
                <span class="text-lg font-black text-red-500">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection