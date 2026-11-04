<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan - Poser Patrol Skateshop</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h2 { margin: 0; text-transform: uppercase; color: #dc2626; }
        .header p { margin: 5px 0 0; font-size: 10px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid #ddd; }
        th { background-color: #f4f4f4; padding: 8px; text-align: left; text-transform: uppercase; font-size: 10px; }
        td { padding: 8px; }
        .total-box { margin-top: 20px; text-align: right; font-size: 14px; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <h2>POSER PATROL SKATESHOP</h2>
        <p>Laporan Penjualan Resmi (Transaksi Selesai) - Dicetak tanggal: {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>No. Order</th>
                <th>Nama Pelanggan</th>
                <th>Metode Bayar</th>
                <th>Total Transaksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($completedOrders as $index => $order)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $order->updated_at->format('d/m/Y H:i') }}</td>
                    <td><strong>{{ $order->order_number }}</strong></td>
                    <td>{{ $order->shipping_name }}</td>
                    <td>{{ $order->payment_method }}</td>
                    <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Belum ada transaksi selesai.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total-box">
        Total Pendapatan Bersih: <span style="color: #16a34a;">Rp {{ number_format($totalIncome, 0, ',', '.') }}</span>
    </div>

</body>
</html>