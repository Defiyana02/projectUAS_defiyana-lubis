@extends('layouts.dashboard')

@section('content')
    <h2>Edit Produk</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('products.update', $row->id) }}" method="POST">
                @csrf
                @method('PUT') {{-- Wajib ada untuk proses Update --}}

                {{-- 1. Nama Produk --}}
                <div class="mb-3">
                    <label for="name" class="form-label fw-bold">Nama Produk</label>
                    <input type="text" class="form-control" name="name" id="name" value="{{ $row->name }}" required>
                </div>

                {{-- 2. Brand --}}
                <div class="mb-3">
                    <label for="brand_id" class="form-label fw-bold">Brand</label>
                    <select class="form-control" name="brand_id" id="brand_id" required>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ $row->brand_id == $brand->id ? 'selected' : '' }}>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- 3. Kategori --}}
                <div class="mb-3">
                    <label for="category_id" class="form-label fw-bold">Kategori</label>
                    <select class="form-control" name="category_id" id="category_id" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $row->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- 4. Harga --}}
                <div class="mb-3">
                    <label for="base_price" class="form-label fw-bold">Harga</label>
                    <input type="number" class="form-control" name="base_price" id="base_price" value="{{ $row->base_price }}" required>
                </div>

                {{-- TOMBOL AKSI --}}
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary ms-2">Batal</a>
                </div>

            </form>

        </div>
    </div>
@endsection