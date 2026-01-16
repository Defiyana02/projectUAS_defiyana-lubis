@extends('layouts.dashboard')

@section('content')
    <h2>Edit Order</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('orders.update', $order->id) }}" method="POST">
                @csrf
                @method('PUT') {{-- Wajib ada untuk proses Update --}}

                {{-- 1. Tanggal Order --}}
                <div class="mb-3">
                    <label for="order_date" class="form-label fw-bold">Tanggal Order</label>
                    <input type="date" class="form-control" name="order_date" id="order_date" value="{{ $order->order_date }}" required>
                </div>

                {{-- 2. Nama Pelanggan --}}
                <div class="mb-3">
                    <label for="customer_name" class="form-label fw-bold">Nama Pelanggan</label>
                    <input type="text" class="form-control" name="customer_name" id="customer_name" value="{{ $order->customer_name }}" required>
                </div>

                {{-- 3. Pilih Produk --}}
                <div class="mb-3">
                    <label for="product_id" class="form-label fw-bold">Produk</label>
                    <select class="form-control" name="product_id" id="product_id" required>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ $order->product_id == $product->id ? 'selected' : '' }}>
                                {{ $product->name }} (Rp {{ number_format($product->base_price) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- 4. Quantity (Jumlah) --}}
                <div class="mb-3">
                    <label for="quantity" class="form-label fw-bold">Jumlah</label>
                    <input type="number" class="form-control" name="quantity" id="quantity" value="{{ $order->quantity }}" min="1" required>
                </div>

                {{-- 5. Status --}}
                <div class="mb-3">
                    <label for="status" class="form-label fw-bold">Status Pembayaran</label>
                    <select class="form-control" name="status" id="status" required>
                        <option value="Unpaid" {{ $order->status == 'Unpaid' ? 'selected' : '' }}>Unpaid</option>
                        <option value="Paid" {{ $order->status == 'Paid' ? 'selected' : '' }}>Paid</option>
                    </select>
                </div>

                {{-- TOMBOL AKSI --}}
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Update Order</button>
                    <a href="{{ route('orders.index') }}" class="btn btn-secondary ms-2">Batal</a>
                </div>

            </form>

        </div>
    </div>
@endsection