@extends('layouts.dashboard')

@section('content')
<h2>Tambah Order Baru</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('orders.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Tanggal Order</label>
                <input type="date" class="form-control" name="order_date" value="{{ date('Y-m-d') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Pilih Pelanggan</label>
                <select class="form-control" name="customer_id" required>

                    @foreach($customers as $customer)
                    <option value="{{ $customer->id }}">
                        {{ $customer->name }} ({{ $customer->phone }})
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Pilih Produk</label>
                <select class="form-control" name="product_id" required>
                    {{-- Baris "-- Pilih Produk --" sudah dihapus --}}
                    @foreach($products as $product)
                    <option value="{{ $product->id }}">
                        {{ $product->name }} (Rp {{ number_format($product->base_price) }})
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah</label>
                <input type="number" class="form-control" name="quantity" min="1" value="1" required>
            </div>

            <button type="submit" class="btn btn-primary" style="background-color: #F472B6; border-color: #F472B6;">Simpan Transaksi</button>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary ms-2">Batal</a>
        </form>
    </div>
</div>
@endsection