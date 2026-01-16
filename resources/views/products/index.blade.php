@extends('layouts.dashboard')

@section('content')

    <h2>Produk</h2>

    <a href="{{ route('products.create') }}" class="btn btn-primary mb-3" style="background-color: #F472B6; border-color: #F472B6;">Tambah Data</a>

    {{-- Menampilkan pesan sukses jika ada --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th>Brand</th>
                <th>Harga</th>
                <th>Varian (Stok)</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            {{-- PERBAIKAN: Menggunakan 'as $row' agar cocok dengan pemanggilan $row->... di bawahnya --}}
            @foreach($rows as $row)
                <tr>
                    <td>{{ $row->name }}</td>
                    {{-- Tambahkan null coalescing (??) untuk jaga-jaga jika brand terhapus --}}
                    <td>{{ $row->brand->name ?? '-' }}</td>
                    <td>Rp {{ number_format($row->base_price) }}</td>
                    <td>
                        {{-- Menampilkan list varian (warna/shade) --}}
                        <ul class="mb-0 ps-3">
                            @foreach($row->variants as $variant)
                                <li>{{ $variant->name }} ({{ $variant->stock }})</li>
                            @endforeach
                        </ul>
                    </td>
                    <td>
                        {{-- Tombol Edit --}}
                        <a href="{{ route('products.edit', $row->id) }}" class="btn btn-primary btn-sm" style="background-color: #F472B6; border-color: #F472B6;">Edit</a>

                        {{-- Tombol Hapus --}}
                        <form action="{{ route('products.destroy', $row->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" style="background-color: #F472B6; border-color: #F472B6;"
                                onclick="return confirm('Yakin ingin menghapus data?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach

        </tbody>
    </table>
@endsection