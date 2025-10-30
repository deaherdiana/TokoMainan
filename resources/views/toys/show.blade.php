@extends('layouts.app')

@section('title', 'Detail Mainan')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Detail Mainan</h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('toys.index') }}">Mainan</a></li>
            <li class="breadcrumb-item active">Detail</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Informasi Mainan</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Nama Mainan</th>
                        <td>: <strong>{{ $toy->nama_mainan }}</strong></td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>: <span class="badge bg-primary">{{ $toy->category->nama_kategori }}</span></td>
                    </tr>
                    <tr>
                        <th>Supplier</th>
                        <td>: {{ $toy->supplier->nama_supplier }}</td>
                    </tr>
                    <tr>
                        <th>Harga</th>
                        <td>: <strong class="text-success">Rp {{ number_format($toy->harga, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr>
                        <th>Stok</th>
                        <td>: 
                            @if($toy->stok < 10)
                                <span class="badge bg-danger">{{ $toy->stok }} (Stok Rendah!)</span>
                            @else
                                <span class="badge bg-success">{{ $toy->stok }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>: {{ $toy->deskripsi ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Dibuat Tanggal</th>
                        <td>: {{ $toy->created_at->format('d-m-Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Terakhir Update</th>
                        <td>: {{ $toy->updated_at->format('d-m-Y H:i') }}</td>
                    </tr>
                </table>
                <div class="d-flex gap-2">
                    <a href="{{ route('toys.edit', $toy->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="{{ route('toys.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <form action="{{ route('toys.destroy', $toy->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus mainan ini?')">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Info Card -->
        <div class="card mb-3">
            <div class="card-body text-center">
                <i class="bi bi-gift text-primary" style="font-size: 80px;"></i>
                <h5 class="mt-3">{{ $toy->nama_mainan }}</h5>
            </div>
        </div>

        <!-- Related Info -->
        <div class="card">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0">Informasi Terkait</h6>
            </div>
            <div class="card-body">
                <p class="mb-2"><strong>Kategori:</strong></p>
                <p>{{ $toy->category->deskripsi ?? 'Tidak ada deskripsi' }}</p>
                <hr>
                <p class="mb-2"><strong>Supplier:</strong></p>
                <p class="mb-1">{{ $toy->supplier->nama_supplier }}</p>
                <small class="text-muted">{{ $toy->supplier->kontak ?? '-' }}</small>
            </div>
        </div>
    </div>
</div>
@endsection