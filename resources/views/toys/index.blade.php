@extends('layouts.app')

@section('title', 'Data Mainan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Data Mainan</h2>
        <p class="text-muted">Kelola produk mainan</p>
    </div>
    <a href="{{ route('toys.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Mainan
    </a>
</div>

<!-- Search Form -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('toys.index') }}" method="GET">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari mainan, kategori, atau supplier..." value="{{ $search }}">
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-search"></i> Cari
                </button>
                @if($search)
                <a href="{{ route('toys.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Reset
                </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Toys Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Mainan</th>
                        <th>Kategori</th>
                        <th>Supplier</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($toys as $index => $toy)
                    <tr>
                        <td>{{ $toys->firstItem() + $index }}</td>
                        <td><strong>{{ $toy->nama_mainan }}</strong></td>
                        <td><span class="badge bg-primary">{{ $toy->category->nama_kategori }}</span></td>
                        <td>{{ $toy->supplier->nama_supplier }}</td>
                        <td>Rp {{ number_format($toy->harga, 0, ',', '.') }}</td>
                        <td>
                            @if($toy->stok < 10)
                                <span class="badge bg-danger">{{ $toy->stok }}</span>
                            @else
                                <span class="badge bg-success">{{ $toy->stok }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('toys.show', $toy->id) }}" class="btn btn-sm btn-info" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('toys.edit', $toy->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('toys.destroy', $toy->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data mainan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $toys->links() }}
        </div>
    </div>
</div>
@endsection