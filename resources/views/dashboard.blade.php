@extends('layouts.app')

@section('title', 'Dashboard - Toko Mainan')

@section('content')
<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(50px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
    }

    @keyframes float {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-10px);
        }
    }

    .welcome-banner {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        animation: fadeInUp 0.6s ease;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
    }

    .welcome-banner::before {
        content: '🎮';
        position: absolute;
        font-size: 20rem;
        right: -5rem;
        top: -8rem;
        opacity: 0.08;
        animation: float 6s ease-in-out infinite;
    }

    .welcome-banner h1 {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .welcome-banner .subtitle {
        font-size: 1.1rem;
        opacity: 0.95;
    }

    .stat-card {
        border: none;
        border-radius: 20px;
        color: white;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        animation: fadeInUp 0.6s ease;
        overflow: hidden;
        position: relative;
        cursor: pointer;
        height: 100%;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: rgba(255,255,255,0.1);
        transform: rotate(45deg);
        transition: all 0.6s ease;
    }

    .stat-card:hover::before {
        top: -100%;
        right: -100%;
    }

    .stat-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 50px rgba(0,0,0,0.25);
    }

    .stat-card .stat-icon {
        font-size: 3.5rem;
        opacity: 0.25;
        transition: all 0.4s ease;
    }

    .stat-card:hover .stat-icon {
        opacity: 0.4;
        animation: pulse 1.5s infinite;
    }

    .stat-card h2 {
        font-size: 2.5rem;
        font-weight: 800;
        margin: 0;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }

    .stat-card h6 {
        font-size: 0.9rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .stat-card small {
        font-size: 0.8rem;
        opacity: 0.9;
    }

    .stat-card:nth-child(1) { animation-delay: 0.1s; }
    .stat-card:nth-child(2) { animation-delay: 0.2s; }
    .stat-card:nth-child(3) { animation-delay: 0.3s; }
    .stat-card:nth-child(4) { animation-delay: 0.4s; }

    .alert-card {
        border: none;
        border-radius: 20px;
        animation: slideInRight 0.8s ease;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        border-left: 5px solid #ffc107;
    }

    .quick-action-card {
        border: none;
        border-radius: 20px;
        transition: all 0.3s ease;
        animation: fadeInUp 1s ease;
        background: white;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        height: 100%;
    }

    .quick-action-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }

    .quick-action-icon {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
    }

    .quick-action-icon::after {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: inherit;
        opacity: 0.3;
        transform: scale(1);
        transition: all 0.4s ease;
    }

    .quick-action-card:hover .quick-action-icon {
        transform: rotate(360deg) scale(1.1);
    }

    .quick-action-card:hover .quick-action-icon::after {
        transform: scale(1.3);
        opacity: 0;
    }

    .table-card {
        border: none;
        border-radius: 20px;
        animation: fadeInUp 0.9s ease;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }

    .table-modern thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .table-modern thead th {
        border: none;
        padding: 1rem;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }

    .table-modern thead th:first-child {
        border-radius: 15px 0 0 0;
    }

    .table-modern thead th:last-child {
        border-radius: 0 15px 0 0;
    }

    .table-modern tbody tr {
        transition: all 0.3s ease;
    }

    .table-modern tbody tr:hover {
        background: rgba(102, 126, 234, 0.05);
        transform: scale(1.01);
    }

    .badge-modern {
        padding: 0.5rem 1rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 1.5rem;
        position: relative;
        padding-left: 1rem;
    }

    .section-title::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 5px;
        height: 30px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px;
    }
</style>

<!-- Welcome Banner -->
<div class="welcome-banner">
    <div class="row align-items-center">
        <div class="col-md-9">
            <h1>👋 Hai, Selamat Datang!</h1>
            <p class="subtitle mb-0">
                <i class="bi bi-calendar-check me-2"></i>{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}
                <span class="mx-3">|</span>
                <i class="bi bi-clock me-2"></i>{{ \Carbon\Carbon::now()->format('H:i') }} WIB
            </p>
        </div>
        <div class="col-md-3 text-end d-none d-md-block">
            <div class="bg-white bg-opacity-25 p-3 rounded-3">
                <h3 class="mb-0 fw-bold">{{ \Carbon\Carbon::now()->format('H:i') }}</h3>
                <small>Waktu Server</small>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-2">Total Mainan</h6>
                        <h2>{{ $totalToys }}</h2>
                        <small>Produk Tersedia</small>
                    </div>
                    <i class="bi bi-gift stat-icon"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-2">Kategori</h6>
                        <h2>{{ $totalCategories }}</h2>
                        <small>Jenis Kategori</small>
                    </div>
                    <i class="bi bi-folder stat-icon"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-2">Supplier</h6>
                        <h2>{{ $totalSuppliers }}</h2>
                        <small>Mitra Supplier</small>
                    </div>
                    <i class="bi bi-truck stat-icon"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-2">Total Stok</h6>
                        <h2>{{ $totalStok }}</h2>
                        <small>Unit Tersedia</small>
                    </div>
                    <i class="bi bi-box-seam stat-icon"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Low Stock Alert -->
@if($lowStockToys->count() > 0)
<div class="alert-card alert alert-warning mb-4">
    <div class="d-flex align-items-start">
        <div class="flex-shrink-0">
            <i class="bi bi-exclamation-triangle-fill fs-1 me-3"></i>
        </div>
        <div class="flex-grow-1">
            <h5 class="alert-heading fw-bold mb-2">
                <i class="bi bi-bell-fill me-2"></i>Peringatan Stok Rendah!
            </h5>
            <p class="mb-3">Terdapat <strong class="text-danger">{{ $lowStockToys->count() }}</strong> mainan dengan stok di bawah 10 unit. Segera lakukan restok untuk menghindari kehabisan produk!</p>
            
            <div class="table-responsive">
                <table class="table table-hover table-modern mb-0">
                    <thead>
                        <tr>
                            <th>Nama Mainan</th>
                            <th>Kategori</th>
                            <th>Supplier</th>
                            <th width="10%">Stok</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lowStockToys as $toy)
                        <tr>
                            <td class="fw-bold">{{ $toy->nama_mainan }}</td>
                            <td><span class="badge bg-primary badge-modern">{{ $toy->category->nama_kategori }}</span></td>
                            <td>{{ $toy->supplier->nama_supplier }}</td>
                            <td>
                                <span class="badge bg-danger badge-modern">
                                    <i class="bi bi-exclamation-circle"></i> {{ $toy->stok }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('toys.edit', $toy->id) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil"></i> Update
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Quick Actions -->
<h3 class="section-title">Quick Actions</h3>
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="quick-action-card">
            <div class="card-body text-center p-4">
                <div class="quick-action-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <i class="bi bi-gift text-white fs-1"></i>
                </div>
                <h5 class="fw-bold mb-2">Tambah Mainan</h5>
                <p class="text-muted mb-4">Tambahkan produk mainan baru ke inventori</p>
                <a href="{{ route('toys.create') }}" class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-plus-circle"></i> Tambah Sekarang
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="quick-action-card">
            <div class="card-body text-center p-4">
                <div class="quick-action-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <i class="bi bi-folder text-white fs-1"></i>
                </div>
                <h5 class="fw-bold mb-2">Kelola Kategori</h5>
                <p class="text-muted mb-4">Atur dan kelola kategori mainan</p>
                <a href="{{ route('categories.index') }}" class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-gear"></i> Kelola Sekarang
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="quick-action-card">
            <div class="card-body text-center p-4">
                <div class="quick-action-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <i class="bi bi-truck text-white fs-1"></i>
                </div>
                <h5 class="fw-bold mb-2">Kelola Supplier</h5>
                <p class="text-muted mb-4">Atur data supplier dan mitra bisnis</p>
                <a href="{{ route('suppliers.index') }}" class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-gear"></i> Kelola Sekarang
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Info Cards -->
<div class="row g-4">
    <div class="col-md-6">
        <div class="table-card">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">
                    <i class="bi bi-info-circle text-primary me-2"></i>Informasi Sistem
                </h5>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Total Produk:</span>
                    <strong>{{ $totalToys }} Items</strong>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Total Stok:</span>
                    <strong>{{ $totalStok }} Unit</strong>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Kategori Aktif:</span>
                    <strong>{{ $totalCategories }} Kategori</strong>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Supplier Terdaftar:</span>
                    <strong>{{ $totalSuppliers }} Supplier</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Stok Rendah:</span>
                    <strong class="text-danger">{{ $lowStockToys->count() }} Produk</strong>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="table-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">
                    <i class="bi bi-graph-up-arrow me-2"></i>Statistik Cepat
                </h5>
                <div class="row text-center">
                    <div class="col-6 mb-4">
                        <div class="bg-white bg-opacity-25 p-3 rounded-3">
                            <h2 class="fw-bold mb-1">{{ $totalToys }}</h2>
                            <small>Total Produk</small>
                        </div>
                    </div>
                    <div class="col-6 mb-4">
                        <div class="bg-white bg-opacity-25 p-3 rounded-3">
                            <h2 class="fw-bold mb-1">{{ $totalStok }}</h2>
                            <small>Total Stok</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-white bg-opacity-25 p-3 rounded-3">
                            <h2 class="fw-bold mb-1">{{ $totalCategories }}</h2>
                            <small>Kategori</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-white bg-opacity-25 p-3 rounded-3">
                            <h2 class="fw-bold mb-1">{{ $totalSuppliers }}</h2>
                            <small>Supplier</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection