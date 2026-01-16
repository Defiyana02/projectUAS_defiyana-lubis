<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Customer;

class OrderController extends Controller
{
    // 1. Menampilkan Daftar Order
    public function index()
    {
        // Ambil data order beserta data produknya (eager loading)
        // latest() agar data terbaru muncul di atas
        $orders = Order::with('product')->latest()->get();
        return view('orders.index', compact('orders'));
    }

    // 2. Menampilkan Form Tambah
    public function create()
    {
        $products = Product::all();
        $customers = Customer::all(); // <--- Ambil semua data pelanggan

        // Kirim products DAN customers ke view
        return view('orders.create', compact('products', 'customers'));
    }

    // 3. Proses Simpan Data Baru
    public function store(Request $request)
    {
        $request->validate([
            'order_date'    => 'required|date',
            'customer_id'   => 'required|exists:customers,id', // Validasi ID
            'product_id'    => 'required|exists:products,id',
            'quantity'      => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);
        $total   = $product->base_price * $request->quantity;

        Order::create([
            'order_date'    => $request->order_date,
            'customer_id'   => $request->customer_id, // Simpan ID
            'product_id'    => $request->product_id,
            'quantity'      => $request->quantity,
            'total_price'   => $total,
            'status'        => 'Paid'
        ]);

        return redirect()->route('orders.index')->with('success', 'Order berhasil ditambahkan');
    }

    // 4. Menampilkan Form Edit
    public function edit($id)
    {
        // Ambil data order yang mau diedit
        $order = Order::findOrFail($id);

        // Ambil data semua produk (untuk dropdown)
        $products = Product::all();

        // Kirim ke view
        return view('orders.edit', compact('order', 'products'));
    }

    // 5. Proses Simpan Perubahan (Update)
    public function update(Request $request, $id)
    {
        // Validasi input (opsional tapi disarankan)
        $request->validate([
            'order_date'    => 'required|date',
            'customer_name' => 'required',
            'product_id'    => 'required|exists:products,id',
            'quantity'      => 'required|integer|min:1',
            'status'        => 'required'
        ]);

        // Ambil data order lama
        $order = Order::findOrFail($id);

        // Ambil harga produk yang dipilih (jika user mengganti produk/qty)
        $product = Product::findOrFail($request->product_id);

        // Hitung ulang total harga
        $newTotal = $product->base_price * $request->quantity;

        // Update data ke database
        $order->update([
            'order_date'    => $request->order_date,
            'customer_name' => $request->customer_name,
            'product_id'    => $request->product_id,
            'quantity'      => $request->quantity,
            'total_price'   => $newTotal, // Update total harga otomatis
            'status'        => $request->status,
        ]);

        // PERBAIKAN UTAMA: Harus ada redirect agar tidak blank putih
        return redirect()->route('orders.index')->with('success', 'Data order berhasil diperbarui');
    }

    // 6. Proses Hapus Data (Destroy)
    // Tambahkan ini agar tombol Hapus di index.blade.php berfungsi
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Data order berhasil dihapus');
    }
}
