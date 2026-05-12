@extends('layouts.app')

@section('title', 'Barang')
@section('page-title', 'Kelola Barang')

@section('content')
<div class="card">
    <div class="card-header py-3">
        <div class="row align-items-center g-3">
            <div class="col-md-6">
                <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Daftar Barang</h5>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="{{ route('products.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Barang
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('products.index') }}" class="row g-3 mb-4">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Cari nama barang..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id_category }}" {{ request('category') == $cat->id_category ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <div class="d-grid d-md-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary flex-grow-1">
                        <i class="bi bi-arrow-clockwise me-1"></i> Reset
                    </a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Foto</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Penyimpanan</th>
                        <th class="text-center">Stok</th>
                        <th>Harga</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                @if($product->photo)
                                    <img src="{{ asset('storage/' . $product->photo) }}" alt="{{ $product->name }}" class="product-img">
                                @else
                                    <div class="product-img bg-light d-flex align-items-center justify-content-center">
                                        <i class="bi bi-image text-muted"></i>
                                    </div>
                                @endif
                            </td>
                            <td>{{ $product->name }}</td>
                            <td><span class="badge bg-secondary">{{ $product->category->name }}</span></td>
                            <td>{{ $product->storage ?? '-' }}</td>
                            <td class="text-center">
                                @if($product->stock == 0)
                                    <span class="badge badge-stock-out">Habis</span>
                                @elseif($product->stock <= $product->min_stock)
                                    <span class="badge badge-stock-low">{{ $product->stock }}</span>
                                @else
                                    <span class="badge badge-stock-ok">{{ $product->stock }}</span>
                                @endif
                            </td>
                            <td>Rp {{ number_format($product->sell_price ?? 0, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-outline-info" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-success" title="Tambah Stok" onclick="stockIn('{{ route('products.stock-in', $product) }}', '{{ $product->name }}')">
                                        <i class="bi bi-plus-circle"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger" title="Hapus" onclick="confirmDelete('{{ route('products.destroy', $product) }}', '{{ $product->name }}')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Tidak ada data barang
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <small class="text-muted">Menampilkan {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} dari {{ $products->total() }} barang</small>
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function stockIn(url, name) {
    Swal.fire({
        title: 'Tambah Stok',
        html: `Menambah stok untuk <strong>${name}</strong>`,
        input: 'number',
        inputLabel: 'Jumlah Stok',
        inputValue: 1,
        inputAttributes: {
            min: 1,
            step: 1
        },
        showCancelButton: true,
        confirmButtonColor: '#16a34a',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Tambah',
        cancelButtonText: 'Batal',
        inputValidator: (value) => {
            if (!value || parseInt(value) < 1) {
                return 'Jumlah stok minimal 1';
            }
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = url;
            form.innerHTML = `@csrf<input name="quantity" value="${result.value}">`;
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
@endpush
