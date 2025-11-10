<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductAdminController extends Controller
{
    // Halaman admin - list semua produk
    public function index()
    {
        $products = Product::orderBy('order')->get();
        return view('admin.product.index', compact('products'));
    }

    // Form tambah produk
    public function create()
    {
        return view('admin.product.createproduct');
    }

    // Simpan produk baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'features' => 'nullable|array', // ✅ ubah dari string ke array
            'features.*' => 'nullable|string', // ✅ tiap elemen array harus string
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|in:on,1,0,true,false',

            // ✅ SEO validation
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
            'meta_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // ✅ Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        // ✅ Handle SEO image upload
        if ($request->hasFile('meta_image')) {
            $validated['meta_image'] = $request->file('meta_image')->store('seo', 'public');
        }

        // ✅ Convert fitur dari array ke JSON
        if ($request->filled('features')) {
            $validated['features'] = json_encode(array_filter($request->features));
        } else {
            $validated['features'] = null;
        }

        // ✅ Generate slug otomatis
        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        // ✅ Auto generate SEO jika kosong
        if (empty($validated['meta_title'])) {
            $validated['meta_title'] = Str::limit($validated['name'], 60);
        }
        if (empty($validated['meta_description'])) {
            $validated['meta_description'] = Str::limit(strip_tags($validated['description']), 160);
        }

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan beserta data SEO!');
    }


    // Form edit produk
    public function edit(Product $product)
    {
        return view('admin.product.editproduct', compact('product'));
    }

    // Update produk
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'features' => 'nullable|string', // ✅ textarea string, bukan array
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|in:on,1,0,true,false',

            // ✅ SEO validation
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
            'meta_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // ✅ Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        // ✅ Handle SEO image upload
        if ($request->hasFile('meta_image')) {
            $validated['meta_image'] = $request->file('meta_image')->store('seo', 'public');
        }

        // ✅ Convert fitur dari textarea ke JSON
        if ($request->filled('features')) {
            $features = preg_split("/\r\n|\n|\r/", trim($request->features));
            $validated['features'] = json_encode(array_filter($features));
        } else {
            $validated['features'] = null;
        }

        // ✅ Slug tetap update jika nama berubah
        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        // ✅ Auto generate SEO jika kosong
        if (empty($validated['meta_title'])) {
            $validated['meta_title'] = Str::limit($validated['name'], 60);
        }
        if (empty($validated['meta_description'])) {
            $validated['meta_description'] = Str::limit(strip_tags($validated['description']), 160);
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    // Hapus produk
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        if ($product->meta_image) {
            Storage::disk('public')->delete($product->meta_image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}