@extends('layouts.app')

@section('title', 'Data Supplier')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Data Supplier</h2>
        <p class="text-muted">Kelola data supplier mainan</p>
    </div>
    <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Supplier
    </a>
</div>

<!-- Search Form -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('suppliers.index') }}" method="GET">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari supplier..." value="{{ $search ?? '' }}">
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-search"></i> Cari
                </button>
                @if($search ?? false)
                <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Reset
                </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Suppliers Table -->
<div class="card">
    <div class="card-body">
        @if($suppliers->total() > 0)
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Supplier</th>
                        <th>Kontak</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($suppliers as $index => $supplier)
                    <tr>
                        <td>{{ $suppliers->firstItem() + $index }}</td>
                        <td><strong>{{ $supplier->nama_supplier }}</strong></td>
                        <td>{{ $supplier->kontak ?? '-' }}</td>
                        <td>{{ $supplier->email ?? '-' }}</td>
                        <td>{{ Str::limit($supplier->alamat, 30) ?? '-' }}</td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('suppliers.show', $supplier->id) }}" 
                                   class="btn btn-sm btn-info" 
                                   title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('suppliers.edit', $supplier->id) }}" 
                                   class="btn btn-sm btn-warning" 
                                   title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('suppliers.destroy', $supplier->id) }}" 
                                      method="POST" 
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Yakin ingin menghapus?')" 
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination Info & Links -->
        <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap">
            <div class="mb-2 mb-md-0">
                <p class="text-muted mb-0">
                    Menampilkan <strong>{{ $suppliers->firstItem() }}</strong> 
                    sampai <strong>{{ $suppliers->lastItem() }}</strong> 
                    dari <strong>{{ $suppliers->total() }}</strong> data
                </p>
            </div>
            
            <div>
                {{ $suppliers->links() }}
            </div>
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
            <h5 class="mt-3 text-muted">
                @if($search)
                    Tidak ada data yang sesuai dengan pencarian "{{ $search }}"
                @else
                    Belum ada data supplier
                @endif
            </h5>
            @if(!$search)
            <a href="{{ route('suppliers.create') }}" class="btn btn-primary mt-3">
                <i class="bi bi-plus-circle"></i> Tambah Supplier Pertama
            </a>
            @endif
        </div>
        @endif
    </div>
</div>

<style>
/* Custom Pagination Style */
.pagination {
    margin-bottom: 0;
}

.pagination .page-link {
    color: #667eea;
    border: 1px solid #dee2e6;
    padding: 0.5rem 0.75rem;
    margin: 0 2px;
    border-radius: 6px;
}

.pagination .page-item.active .page-link {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
    color: white;
}

.pagination .page-link:hover {
    background-color: #f8f9fa;
    color: #764ba2;
    border-color: #667eea;
}

.pagination .page-item.disabled .page-link {
    color: #6c757d;
    background-color: #fff;
    border-color: #dee2e6;
}

/* Responsive pagination */
@media (max-width: 576px) {
    .pagination {
        font-size: 0.875rem;
    }
    
    .pagination .page-link {
        padding: 0.375rem 0.5rem;
    }
}
</style>
@endsection