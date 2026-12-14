<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $products = Auth::user()->wishlist()->withAvg('reviews', 'rating')->withCount('reviews')->latest('wishlists.id')->get();
        return view('wishlist.index', compact('products'));
    }

    public function toggle($id)
    {
        $product = Product::findOrFail($id);
        $result  = Auth::user()->wishlist()->toggle($product->id);
        $added   = count($result['attached']) > 0;

        return redirect()->back()->with('success', $added ? 'Ditambahkan ke wishlist.' : 'Dihapus dari wishlist.');
    }
}
