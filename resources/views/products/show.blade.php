@extends('layouts.app')

@section('title', 'Detail Barang')
@section('page-title', 'Detail Barang')

@section('content')
<div class="card">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Detail Barang</h5>
        <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-4 text-center">
                @if($product->photo)
                    <img src="{{ asset('storage/' . $product->photo) }}" alt="{{ $product->name }}" class="img-fluid rounded shadow-sm" style="max-height: 250px;">
                @else
                    <div class="bg-light rounded d-flex align-items-center justify-content-center shadow-sm" style="height: 250px;">
                        <i class="bi bi-image text-muted" style="font-size: 4rem;"></i>
                    </div>
                @endif
            </div>
            <div class="col-md-8">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 150px;">Nama Barang</th>
                        <td>: {{ $product->name }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>: <span class="badge bg-primary">{{ $product->category->name }}</span></td>
                    </tr>
                    <tr>
                        <th>Stok</th>
                        <td>:
                            @if($product->stock == 0)
                                <span class="badge badge-stock-out">Stok Habis</span>
                            @elseif($product->stock <= $product->min_stock)
                                <span class="badge badge-stock-low">{{ $product->stock }} (Menipis)</span>
                            @else
                                <span class="badge badge-stock-ok">{{ $product->stock }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Stok Minimal</th>
                        <td>: {{ $product->min_stock }}</td>
                    </tr>
                    <tr>
                        <th>Satuan</th>
                        <td>: {{ $product->unit ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Penyimpanan</th>
                        <td>: {{ $product->storage ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Harga Jual</th>
                        <td>: Rp {{ number_format($product->sell_price ?? 0, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Harga Beli</th>
                        <td>: Rp {{ number_format($product->purchase_price ?? 0, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>: {{ $product->description ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Dibuat</th>
                        <td>: {{ $product->created_at->format('d M Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Terakhir Diperbarui</th>
                        <td>: {{ $product->updated_at->format('d M Y H:i') }}</td>
                    </tr>
                </table>

                <div class="d-flex gap-2 mt-4">
                    <button type="button" class="btn btn-success" onclick="stockIn('{{ route('products.stock-in', $product) }}', '{{ $product->name }}')">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Stok
                    </button>
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                        <i class="bi bi-pencil me-1"></i> Edit
                    </a>
                    <button type="button" class="btn btn-danger" onclick="confirmDelete('{{ route('products.destroy', $product) }}', '{{ $product->name }}')">
                        <i class="bi bi-trash me-1"></i> Hapus
                    </button>
                </div>
            </div>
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
