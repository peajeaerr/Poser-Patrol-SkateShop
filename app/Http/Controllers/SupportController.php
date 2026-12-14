<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Subscriber;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function index()
    {
        return view('support.index');
    }

    public function subscribe(Request $request)
    {
        $data = $request->validate(['email' => 'required|email|max:255']);
        Subscriber::firstOrCreate(['email' => strtolower($data['email'])]);

        return redirect()->back()->with('success', 'Terima kasih! Email Anda terdaftar di mailing list.');
    }

    /** Lacak pesanan tanpa login: nomor order + nomor HP penerima */
    public function track(Request $request)
    {
        $order = null;
        $notFound = false;

        if ($request->filled('order_number') && $request->filled('phone')) {
            $digits = fn ($s) => preg_replace('/\D+/', '', (string) $s);
            $candidate = Order::with(['items.product', 'events'])
                ->where('order_number', strtoupper(trim($request->order_number)))
                ->first();

            if ($candidate && substr($digits($candidate->shipping_phone), -8) === substr($digits($request->phone), -8)) {
                $order = $candidate;
            } else {
                $notFound = true;
            }
        }

        return view('support.track', compact('order', 'notFound'));
    }
}
