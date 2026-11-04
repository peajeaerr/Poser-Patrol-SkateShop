@extends('welcome')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center border-b border-zinc-800 pb-4">
        <h1 class="text-3xl font-black uppercase text-amber-500">Kelola Pesanan Pelanggan</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-xs font-bold text-zinc-400 hover:text-white uppercase transition">← Dashboard Admin</a>
    </div>

    <div class="bg-zinc-900 border border-zinc-800 rounded p-6 overflow-x-auto">
        <table class="w-full text-left text-sm text-zinc-300">
            <thead class="text-xs uppercase bg-zinc-950 text-zinc-400 border-b border-zinc-800">
                <tr>
                    <th class="p-3">No. Order / Waktu</th>
                    <th class="p-3">Pelanggan & Tujuan</th>
                    <th class="p-3">Item Pesanan</th>
                    <th class="p-3">Total Bayar</th>
                    <th class="p-3">Update Status & Resi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                @forelse($orders as $order)
                    <tr class="align-top">
                        <!-- No Order & Tanggal -->
                        <td class="p-3 space-y-1">
                            <span class="font-black text-white block">{{ $order->order_number }}</span>
                            <span class="text-[10px] text-zinc-500 block">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded inline-block bg-zinc-800 text-amber-400 border border-zinc-700">
                                {{ strtoupper($order->payment_method) }}
                            </span>
                        </td>

                        <!-- Pelanggan -->
                        <td class="p-3 text-xs space-y-1">
                            <span class="font-bold text-white block">{{ $order->shipping_name }}</span>
                            <span class="text-zinc-400 block">HP: {{ $order->shipping_phone }}</span>
                            <span class="text-zinc-500 block line-clamp-2">{{ $order->shipping_address }}</span>
                        </td>

                        <!-- Item Pesanan -->
                        <td class="p-3 text-xs space-y-1">
                            @foreach($order->items as $item)
                                <div class="text-zinc-300">
                                    • {{ $item->product->name ?? 'Produk Dihapus' }} <span class="text-zinc-500">({{ $item->quantity }}x)</span>
                                </div>
                            @endforeach
                        </td>

                        <!-- Total -->
                        <td class="p-3 font-black text-red-500 text-sm">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </td>

                        <!-- Form Update Status & Resi -->
                        <td class="p-3">
                            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="space-y-2">
                                @csrf
                                <div>
                                    <select name="status" class="w-full bg-zinc-950 border border-zinc-700 text-white text-xs p-1.5 rounded focus:outline-none">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="diproses" {{ $order->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                        <option value="dikirim" {{ $order->status == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                                        <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                        <option value="dibatalkan" {{ $order->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                    </select>
                                </div>
                                <div>
                                    <input type="text" name="tracking_number" value="{{ $order->tracking_number }}" placeholder="Input No. Resi" class="w-full bg-zinc-950 border border-zinc-700 text-white text-xs p-1.5 rounded focus:outline-none">
                                </div>
                                <button type="submit" class="w-full bg-amber-600 hover:bg-amber-700 text-white font-bold uppercase text-[10px] py-1.5 rounded transition">
                                    Simpan Perubahan
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-zinc-500">Belum ada pesanan masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection