<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Halaman list produk (untuk user/tampilan publik)
    public function index()
    {
        $products = Product::where('is_active', true)
            ->orderBy('order')
            ->get();
            dd($products);
            return view('admin.product.product', compact('products'));
    }

    // Detail produk (opsional jika mau ada halaman detail)
    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('products.show', compact('product'));
    }

    public function edit($id)
{
    $product = Product::findOrFail($id);
    return view('admin.product.editproduct', compact('product'));
}
}