<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'rating' => 'required|integer|between:1,5',
            'title'  => 'nullable|string|max:100',
            'body'   => 'required|string|min:5|max:1000',
        ], [
            'rating.required' => 'Pilih jumlah bintang.',
            'body.required'   => 'Tulis ulasan Anda.',
            'body.min'        => 'Ulasan minimal 5 karakter.',
        ]);

        Review::updateOrCreate(
            ['product_id' => $product->id, 'user_id' => Auth::id()],
            $data
        );

        return redirect()->to(route('products.show', $product->id) . '#reviews')->with('success', 'Terima kasih, ulasan Anda tersimpan.');
    }

    public function destroy($id)
    {
        $review = Review::where('user_id', Auth::id())->findOrFail($id);
        $productId = $review->product_id;
        $review->delete();

        return redirect()->to(route('products.show', $productId) . '#reviews')->with('success', 'Ulasan dihapus.');
    }
}
