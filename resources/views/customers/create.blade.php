@extends('layouts.dashboard')

@section('content')
<h2>Tambah Pelanggan Baru</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('customers.store') }}" method="POST">
            @csrf

            {{-- 1. Nama Pelanggan --}}
            <div class="mb-3">
                <label class="form-label">Nama Pelanggan</label>
                <input type="text" class="form-control" name="name" placeholder="Masukkan nama lengkap" required>
            </div>

            {{-- 2. No HP --}}
            <div class="mb-3">
                <label class="form-label">No. HP</label>
                <input type="number" class="form-control" name="phone" placeholder="Contoh: 08123456789" required>
            </div>

            {{-- 3. Alamat --}}
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                {{-- Menggunakan Textarea agar bisa muat teks panjang --}}
                <textarea class="form-control" name="address" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
            </div>

            {{-- Tombol Aksi --}}
            <div class="mt-4">
                <button type="submit" class="btn text-white" style="background-color: #F472B6; border-color: #F472B6;">Simpan Pelanggan</button>

                <a href="{{ route('customers.index') }}" class="btn btn-secondary ms-2">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection