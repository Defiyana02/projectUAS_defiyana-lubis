@extends('layouts.dashboard')

@section('content')
    <h2>Tambah Produk</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('products.store') }}" method="POST">
                @csrf

                {{-- 1. Nama Produk (BAGIAN INI YANG DIUBAH) --}}
                <div class="mb-3">
                    <label for="name" class="form-label fw-bold">Nama Produk</label>
                    
                    {{-- Tambahkan @error untuk memberi border merah --}}
                    <input type="text" 
                           class="form-control @error('name') is-invalid @enderror" 
                           name="name" 
                           id="name" 
                           value="{{ old('name') }}" 
                           required>

                    {{-- Menampilkan Pesan Error --}}
                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- 2. Brand (Dropdown) --}}
                <div class="mb-3">
                    <label for="brand_id" class="form-label fw-bold">Brand</label>
                    <select class="form-control" name="brand_id" id="brand_id" required>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- 3. Kategori (Dropdown) --}}
                <div class="mb-3">
                    <label for="category_id" class="form-label fw-bold">Kategori</label>
                    <select class="form-control" name="category_id" id="category_id" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- 4. Harga --}}
                <div class="mb-3">
                    <label for="base_price" class="form-label fw-bold">Harga</label>
                    <input type="number" class="form-control" name="base_price" id="base_price" required>
                </div>

                {{-- 5. Stok (Varian) --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Stok</label>
                    <input type="number" class="form-control" name="variants[0][stock]" required>
                </div>

                {{-- Input Hidden --}}
                <input type="hidden" name="variants[0][name]" value="All Size"> 

                <button type="submit" class="btn btn-primary" style="background-color: #F472B6; border-color: #F472B6;">Simpan</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary ms-2">Batal</a>
            </form>

        </div>
    </div>
@endsection