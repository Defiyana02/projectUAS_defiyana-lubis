@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">
    
    <div class="alert text-white shadow-sm mb-4" role="alert" style="background-color: #F472B6; border: none; border-radius: 12px;">
        <div class="d-flex align-items-center">
            <i class="bi bi-stars fs-1 me-3"></i>
            <div>
                <h4 class="alert-heading fw-bold mb-1">Halo, Selamat Datang di Toko Kosmetik Defi</h4>
                <p class="mb-0">Berikut ringkasan aktivitas toko hari ini.</p>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" 
                         style="background-color: #fdf2f8; color: #F472B6; width: 60px; height: 60px;">
                        <i class="bi bi-bag-heart-fill fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small text-uppercase fw-bold">Total Produk</h6>
                        <h3 class="fw-bold mb-0">6</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" 
                         style="background-color: #fdf2f8; color: #F472B6; width: 60px; height: 60px;">
                        <i class="bi bi-cart-check-fill fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small text-uppercase fw-bold">Pesanan Baru</h6>
                        <h3 class="fw-bold mb-0">3</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" 
                         style="background-color: #fdf2f8; color: #F472B6; width: 60px; height: 60px;">
                        <i class="bi bi-people-fill fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small text-uppercase fw-bold">Pelanggan</h6>
                        <h3 class="fw-bold mb-0">3</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" 
                         style="background-color: #fdf2f8; color: #F472B6; width: 60px; height: 60px;">
                        <i class="bi bi-wallet-fill fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small text-uppercase fw-bold">Omset Hari Ini</h6>
                        <h5 class="fw-bold mb-0">Rp 560.000</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0" style="color: #F472B6;">Pesanan Terbaru</h5>
                    <a href="#" class="btn btn-sm text-white rounded-pill px-3" style="background-color: #F472B6;">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">ID</th>
                                    <th>Pelanggan</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="ps-4 fw-bold">#ORD-001</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="bi bi-person text-secondary"></i>
                                            </div>
                                            <span>yuni</span>
                                        </div>
                                    </td>
                                    <td class="text-muted small">15 Jan 2026</td>
                                    <td class="fw-bold">Rp 150.000</td>
                                    <td><span class="badge bg-success rounded-pill">Selesai</span></td>
                                </tr>
                                <tr>
                                    <td class="ps-4 fw-bold">#ORD-002</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="bi bi-person text-secondary"></i>
                                            </div>
                                            <span>hartika dewi</span>
                                        </div>
                                    </td>
                                    <td class="text-muted small">15 Jan 2026</td>
                                    <td class="fw-bold">Rp 325.000</td>
                                    <td><span class="badge bg-warning text-dark rounded-pill">Proses</span></td>
                                </tr>
                                <tr>
                                    <td class="ps-4 fw-bold">#ORD-003</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="bi bi-person text-secondary"></i>
                                            </div>
                                            <span>esti</span>
                                        </div>
                                    </td>
                                    <td class="text-muted small">14 Jan 2026</td>
                                    <td class="fw-bold">Rp 85.000</td>
                                    <td><span class="badge bg-secondary rounded-pill">Pending</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="fw-bold mb-0" style="color: #F472B6;">Produk Terlaris</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded me-3" style="width: 50px; height: 50px; background-color: #ffe4e6; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-heart-fill text-danger"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold">Foundation</h6>
                            <small class="text-muted">54 Terjual</small>
                        </div>
                        <span class="fw-bold text-success">+12%</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded me-3" style="width: 50px; height: 50px; background-color: #ffe4e6; display: flex; align-items: center; justify-content: center;">
                             <i class="bi bi-droplet-fill text-primary"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold">Lip Cream</h6>
                            <small class="text-muted">32 Terjual</small>
                        </div>
                        <span class="fw-bold text-success">+8%</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="rounded me-3" style="width: 50px; height: 50px; background-color: #ffe4e6; display: flex; align-items: center; justify-content: center;">
                             <i class="bi bi-sun-fill text-warning"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold">Sunscreen</h6>
                            <small class="text-muted">21 Terjual</small>
                        </div>
                        <span class="fw-bold text-secondary">0%</span>
                    </div>
                </div>
            </div>
            
            <div class="d-grid gap-2 mt-3">
                <button class="btn text-white py-2 fw-bold" style="background-color: #F472B6; border-radius: 10px;">
                    <i class="bi bi-plus-circle me-2" </i> Tambah Produk Baru
                </button>
            </div>
        </div>
    </div>
</div>
@endsection