@extends('layouts.dashboard')

@section('content')
    <h2>Edit Data Pelanggan</h2>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('customers.update', $customer->id) }}" method="POST">
                @csrf
                @method('PUT') {{-- Wajib untuk Update --}}

                {{-- 1. Nama Pelanggan --}}
                <div class="mb-3">
                    <label class="form-label">Nama Pelanggan</label>
                    <input type="text" class="form-control" name="name" value="{{ $customer->name }}" required>
                </div>

                {{-- 2. No HP --}}
                <div class="mb-3">
                    <label class="form-label">No. HP</label>
                    <input type="number" class="form-control" name="phone" value="{{ $customer->phone }}" required>
                </div>

                {{-- 3. Alamat --}}
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea class="form-control" name="address" rows="3" required>{{ $customer->address }}</textarea>
                </div>

                {{-- Tombol Aksi --}}
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary" style="background-color: #F472B6; border-color: #F472B6;">Update Pelanggan</button>
                    <a href="{{ route('customers.index') }}" class="btn btn-secondary ms-2" >Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection