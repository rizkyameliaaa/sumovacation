<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class OpentripController extends Controller
{
    public function index()
    {
        // Ambil semua produk dengan relasi ratings dan category (HAPUS 'images')
        $products = Product::with(['ratings', 'category'])
            ->where('status', 'published') // hanya produk aktif
            ->where('visibility', 'public') // hanya yang public
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Hitung rata-rata rating untuk setiap produk
        foreach ($products as $product) {
            $product->avg_rating = $product->averageRating();
            $product->total_ratings = $product->totalRatings();
        }
        
        return view('opentrip', compact('products'));
    }
}