<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductClientController extends Controller
{
    /**
     * Menampilkan daftar produk aktif
     */
    public function index()
    {
        $products = Product::where('is_active', true)->orderBy('order')->get();

            // dd([
            //     'count' => $products->count(),
            //     'products' => $products->toArray()
            // ]);

        return view('client.product.product', compact('products'));
    }

    /**
     * Menampilkan detail produk berdasarkan slug
     */
    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->active()
            ->firstOrFail();

        return view('client.product.show', compact('product'));
    }
}