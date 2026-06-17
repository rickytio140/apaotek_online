<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category; // Pastikan model Category sudah di-import di atas
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // UBAH FUNGSI INDEX MENJADI SEPERTI INI:
    public function index()
    {
        // 1. Ambil semua data produk beserta kategorinya
        $products = Product::with('category')->get();
        
        // 2. KUNCI PERBAIKAN: Ambil data kategori agar tidak bernilai NULL di blade
        $categories = Category::all(); 

        // 3. Kirim kedua data tersebut ke halaman dashboard
        return view('dashboard', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('dashboard')->with('success', 'Produk obat baru berhasil ditambahkan!');
    }
}