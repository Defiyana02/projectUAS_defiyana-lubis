<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // with(['brand', 'category']) mempercepat loading (Eager Loading)
        $rows = Product::with(['brand', 'category'])->latest()->get();

        return view('products.index', compact('rows'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $brands = Brand::all();
        $categories = Category::all();

        return view('products.create', compact('brands', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // --- [PERBAIKAN SYNTAX] ---
        // Struktur validasi sebelumnya salah penempatan kurung siku.
        // Format yang benar: $request->validate([Rules], [Custom Messages]);
        $request->validate([
            'name'        => 'required|unique:products,name',
            'brand_id'    => 'required',
            'category_id' => 'required',
            'base_price'  => 'required|numeric',
        ], [
            'name.unique' => 'Produk ini sudah tersedia, mohon gunakan nama lain.',
        ]);
        // --- BATAS PERBAIKAN ---

        // 1. Simpan Data Produk
        $product = Product::create([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'brand_id'    => $request->brand_id,
            'category_id' => $request->category_id,
            'base_price'  => $request->base_price,
        ]);

        // 2. Simpan Stok (Varian Default)
        if ($request->has('variants')) {
            // Pastikan variants ada isinya sebelum diakses index ke-0
            $stock = $request->variants[0]['stock'] ?? 0;
            
            $product->variants()->create([
                'name'  => 'All Size',
                'sku'   => 'SKU-' . time(),
                'stock' => $stock,
                'price' => $request->base_price,
            ]);
        }

        return redirect('products');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Kosong sesuai kode asli
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $row = Product::findOrFail($id);
        $brands = Brand::all();
        $categories = Category::all();

        return view('products.edit', compact('row', 'brands', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $row = Product::findOrFail($id);

        $row->update([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'brand_id'    => $request->brand_id,
            'category_id' => $request->category_id,
            'base_price'  => $request->base_price,
        ]);

        return redirect('/products');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // --- [SOLUSI UTAMA ERROR TIMEOUT] ---
        // Naikkan batas waktu eksekusi script menjadi 300 detik (5 menit)
        set_time_limit(300); 

        $row = Product::findOrFail($id);

        // [OPSIONAL] Hapus varian dulu secara manual untuk meringankan beban database
        // Jika di database sudah setting 'ON DELETE CASCADE', baris ini tidak perlu.
        // Tapi jika error timeout masih muncul, aktifkan baris di bawah ini:
        // $row->variants()->delete(); 

        $row->delete();

        return redirect('/products');
    }
}