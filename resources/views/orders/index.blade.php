@extends('layouts.dashboard')

@section('content')

    <h2>Daftar Order</h2>

    <a href="{{ route('orders.create') }}" class="btn btn-primary mb-3" style="background-color: #F472B6; border-color: #F472B6;">Tambah Order</a>

    {{-- Menampilkan pesan sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            {{-- Pastikan di Controller kamu mengirim variable $orders --}}
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->order_date }}</td>
                    <td>{{ $order->customer->name ?? 'Pelanggan Terhapus' }}</td>
                    {{-- Menggunakan null coalescing (??) jika produk terhapus --}}
                    <td>{{ $order->product->name ?? 'Produk Dihapus' }}</td>
                    <td>{{ $order->quantity }}</td>
                    <td>Rp {{ number_format($order->total_price) }}</td>
                    <td>
                        <span class="badge bg-{{ $order->status == 'Paid' ? 'success' : 'warning' }}" >
                            {{ $order->status }}
                        </span>
                    </td>
                    <td>
                        {{-- Tombol Edit --}}
                        <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-primary btn-sm" style="background-color: #F472B6; border-color: #F472B6;">Edit</a>

                        {{-- Tombol Hapus --}}
                        <form action="{{ route('orders.destroy', $order->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" style="background-color: #F472B6; border-color: #F472B6;"
                                onclick="return confirm('Yakin ingin menghapus data order ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection