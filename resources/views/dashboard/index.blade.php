@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-primary bg-opacity-10 text-primary me-3">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <h4 class="mb-0">{{ number_format($stats['total_products']) }}</h4>
                    <small class="text-muted">Total Barang</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-info bg-opacity-10 text-info me-3">
                    <i class="bi bi-tags"></i>
                </div>
                <div>
                    <h4 class="mb-0">{{ number_format($stats['total_categories']) }}</h4>
                    <small class="text-muted">Total Kategori</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-warning bg-opacity-10 text-warning me-3">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div>
                    <h4 class="mb-0">{{ number_format($stats['low_stock']) }}</h4>
                    <small class="text-muted">Stok Menipis</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-wrapper bg-danger bg-opacity-10 text-danger me-3">
                    <i class="bi bi-x-circle"></i>
                </div>
                <div>
                    <h4 class="mb-0">{{ number_format($stats['out_of_stock']) }}</h4>
                    <small class="text-muted">Stok Habis</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Barang Terbaru</h5>
                <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th class="text-center">Stok</th>
                                <th>Harga Jual</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentProducts as $product)
                                <tr>
                                    <td>{{ $product->name }}</td>
                                    <td><span class="badge bg-secondary">{{ $product->category->name }}</span></td>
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
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-3 text-muted">
                                        <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                                        Belum ada barang
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header py-3">
                <h5 class="mb-0"><i class="bi bi-exclamation-diamond me-2"></i>Stok Bermasalah</h5>
            </div>
            <div class="card-body">
                @forelse($lowStockProducts as $product)
                    <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                        <div class="flex-shrink-0">
                            @if($product->photo)
                                <img src="{{ asset('storage/' . $product->photo) }}" alt="{{ $product->name }}" class="product-img">
                            @else
                                <div class="product-img bg-light d-flex align-items-center justify-content-center">
                                    <i class="bi bi-image text-muted"></i>
                                </div>
                            @endif
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1">{{ $product->name }}</h6>
                            <small class="text-muted">{{ $product->category->name }}</small>
                        </div>
                        <div class="text-end">
                            @if($product->stock == 0)
                                <span class="badge badge-stock-out">Habis</span>
                            @else
                                <span class="badge badge-stock-low">{{ $product->stock }} tersisa</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-check-circle fs-1 d-block mb-2 text-success"></i>
                        Semua stok dalam keadaan baik
                    </div>
                @endforelse
                @if($lowStockProducts->count() > 0)
                    <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-warning w-100 mt-2">
                        <i class="bi bi-eye me-1"></i> Kelola Stok
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header py-3">
                <h5 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Distribusi per Kategori</h5>
            </div>
            <div class="card-body">
                @forelse($categories as $category)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>{{ $category->name }}</span>
                        <span class="badge bg-primary rounded-pill">{{ $category->products_count }} barang</span>
                    </div>
                    @if(!$loop->last)
                        <hr class="my-1">
                    @endif
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-folder-open fs-1 d-block mb-2"></i>
                        Belum ada kategori
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header py-3">
                <h5 class="mb-0"><i class="bi bi-lightning me-2"></i>Aksi Cepat</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-4">
                        <a href="{{ route('products.create') }}" class="btn btn-outline-primary w-100 py-3">
                            <i class="bi bi-plus-circle fs-3 d-block mb-1"></i>
                            <span>Tambah Barang</span>
                        </a>
                    </div>
                    <div class="col-sm-4">
                        <a href="{{ route('categories.create') }}" class="btn btn-outline-info w-100 py-3">
                            <i class="bi bi-tag fs-3 d-block mb-1"></i>
                            <span>Tambah Kategori</span>
                        </a>
                    </div>
                    <div class="col-sm-4">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-success w-100 py-3">
                            <i class="bi bi-box-seam fs-3 d-block mb-1"></i>
                            <span>Kelola Barang</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
