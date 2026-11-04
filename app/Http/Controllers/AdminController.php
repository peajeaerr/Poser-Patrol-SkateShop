<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Dashboard Admin Overview
    public function dashboard()
    {
        $totalProducts = Product::count();
        $totalOrders   = Order::count();
        $totalRevenue  = Order::where('status', 'selesai')->sum('total_amount');
        $recentOrders  = Order::latest()->take(5)->get();

        return view('admin.dashboard', compact('totalProducts', 'totalOrders', 'totalRevenue', 'recentOrders'));
    }

    // Kelola Semua Pesanan
    public function orders()
    {
        $orders = Order::with('items.product', 'user')->latest()->paginate(10);
        return view('admin.orders', compact('orders'));
    }

    // Update Status & Resi Pesanan
    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status'          => 'required|in:pending,diproses,dikirim,selesai,dibatalkan',
            'tracking_number' => 'nullable|string|max:100',
        ]);

        $order = Order::findOrFail($id);
        $order->update([
            'status'          => $request->status,
            'tracking_number' => $request->tracking_number,
        ]);

        return redirect()->back()->with('success', 'Status pesanan & resi berhasil diupdate!');
    }

    // Halaman Laporan Penjualan
    public function reports()
    {
        $orders = Order::where('status', 'selesai')->latest()->get();
        $totalRevenue = $orders->sum('total_amount');

        return view('admin.reports', compact('orders', 'totalRevenue'));
    }

    // Cetak / Preview Laporan Penjualan
    public function downloadReportPdf()
    {
        $orders = Order::where('status', 'selesai')->latest()->get();
        $totalRevenue = $orders->sum('total_amount');

        return view('admin.reports_pdf', compact('orders', 'totalRevenue'));
    }
}