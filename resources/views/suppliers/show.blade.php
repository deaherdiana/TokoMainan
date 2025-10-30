@extends('layouts.app')

@section('title', 'Detail Supplier')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Detail Supplier</h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('suppliers.index') }}">Supplier</a></li>
            <li class="breadcrumb-item active">Detail</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Informasi Supplier</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Nama Supplier</th>
                        <td>: {{ $supplier->nama_supplier }}</td>
                    </tr>
                    <tr>
                        <th>Kontak</th>
                        <td>: {{ $supplier->kontak ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>: {{ $supplier->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>: {{ $supplier->alamat ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah Mainan</th>
                        <td>: {{ $supplier->toys->count() }} produk</td>
                    </tr>
                </table>
                <div class="d-flex gap-2">
                    <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Daftar Mainan dari Supplier -->
        @if($supplier->toys->count() > 0)
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Mainan dari Supplier Ini</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Mainan</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($supplier->toys as $index => $toy)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $toy->nama_mainan }}</td>
                                <td><span class="badge bg-primary">{{ $toy->category->nama_kategori }}</span></td>
                                <td>Rp {{ number_format($toy->harga, 0, ',', '.') }}</td>
                                <td><span class="badge bg-success">{{ $toy->stok }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection