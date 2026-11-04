@extends('welcome')

@section('content')
<div class="space-y-6">
    <!-- Header Halaman & Tombol Download PDF -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center border-b border-zinc-800 pb-4 gap-4">
        <h1 class="text-3xl font-black uppercase text-amber-500">Laporan Penjualan</h1>
        
        <div class="flex items-center gap-3">
            <!-- Tombol Cetak PDF -->
            <a href="{{ route('admin.reports.pdf') }}" class="bg-red-600 hover:bg-red-700 text-white text-xs font-bold uppercase px-4 py-2.5 rounded flex items-center gap-2 transition">
                📄 Download PDF
            </a>
            
            <!-- Ringkasan Total Pendapatan -->
            <div class="bg-zinc-900 border border-zinc-800 px-4 py-1.5 rounded text-right">
                <span class="text-[10px] text-zinc-400 uppercase font-bold block">Total Pendapatan Bersih:</span>
                <span class="text-xl font-black text-green-500">Rp {{ number_format($totalIncome, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Transaksi Selesai -->
    <div class="bg-zinc-900 border border-zinc-800 rounded p-6 overflow-x-auto">
        <h2 class="text-lg font-bold text-white mb-4 uppercase">Daftar Transaksi Selesai</h2>
        <table class="w-full text-left text-sm text-zinc-300">
            <thead class="text-xs uppercase bg-zinc-950 text-zinc-400 border-b border-zinc-800">
                <tr>
                    <th class="p-3">Tanggal</th>
                    <th class="p-3">No. Order</th>
                    <th class="p-3">Pelanggan</th>
                    <th class="p-3">Metode Bayar</th>
                    <th class="p-3">Total Transaksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                @forelse($completedOrders as $order)
                    <tr>
                        <td class="p-3 text-zinc-400">{{ $order->updated_at->format('d M Y H:i') }}</td>
                        <td class="p-3 font-bold text-white">{{ $order->order_number }}</td>
                        <td class="p-3">{{ $order->shipping_name }}</td>
                        <td class="p-3">{{ $order->payment_method }}</td>
                        <td class="p-3 text-green-500 font-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-zinc-500">Belum ada transaksi selesai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection