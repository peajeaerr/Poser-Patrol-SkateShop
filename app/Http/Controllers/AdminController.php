<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalProducts = Product::count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', 'selesai')->sum('total_amount');
        
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalProducts', 'totalCustomers', 'totalOrders', 'totalRevenue', 'recentOrders'));
    }

    // Kelola Semua Pesanan
    public function orders()
    {
        $orders = Order::with('user', 'items.product')->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    // Update Status Pesanan & Nomor Resi oleh Admin
    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status'          => 'required|in:pending,diproses,dikirim,selesai,dibatalkan',
            'tracking_number' => 'nullable|string|max:100',
        ]);

        $order = Order::findOrFail($id);
        
        $order->update([
            'status'          => $request->status,
            'tracking_number' => $request->tracking_number ?? $order->tracking_number,
        ]);

        return redirect()->back()->with('success', 'Status pesanan #' . $order->order_number . ' berhasil diperbarui!');
    }

    // Laporan Penjualan Lengkap
    public function reports()
    {
        $completedOrders = Order::with('items.product', 'user')
            ->where('status', 'selesai')
            ->latest()
            ->get();

        $totalIncome = $completedOrders->sum('total_amount');

        return view('admin.reports', compact('completedOrders', 'totalIncome'));
    }

    // Export Laporan Penjualan ke PDF
    public function exportPdf()
    {
        $completedOrders = Order::with('items.product', 'user')
            ->where('status', 'selesai')
            ->latest()
            ->get();

        $totalIncome = $completedOrders->sum('total_amount');

        $pdf = Pdf::loadView('admin.reports_pdf', compact('completedOrders', 'totalIncome'));
        return $pdf->download('Laporan_Penjualan_PoserPatrol_' . date('Y-m-d') . '.pdf');
    }
}