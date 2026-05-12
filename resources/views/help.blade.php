@extends('layouts.app')

@section('title', 'Bantuan')
@section('page-title', 'Bantuan Penggunaan Sistem')

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header py-3">
                    <h5 class="mb-0"><i class="bi bi-plus-circle text-primary me-2"></i>Cara Tambah Barang</h5>
                </div>
                <div class="card-body">
                    <ol>
                        <li>Buka menu <strong>Dashboard Barang</strong></li>
                        <li>Klik tombol <strong class="text-primary">Tambah Barang</strong></li>
                        <li>Isi form berikut:
                            <ul>
                                <li><strong>Nama Barang</strong> - wajib diisi</li>
                                <li><strong>Kategori</strong> - pilih dari dropdown</li>
                                <li><strong>Harga</strong> - opsional</li>
                                <li><strong>Stok</strong> - wajib diisi</li>
                                <li><strong>Deskripsi</strong> - opsional</li>
                                <li><strong>Foto Barang</strong> - opsional (JPG/PNG, maks 2MB)</li>
                            </ul>
                        </li>
                        <li>Klik <strong>Simpan</strong></li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header py-3">
                    <h5 class="mb-0"><i class="bi bi-pencil-square text-warning me-2"></i>Cara Edit Barang</h5>
                </div>
                <div class="card-body">
                    <ol>
                        <li>Pada tabel barang, klik tombol <strong class="text-warning"><i
                                    class="bi bi-pencil"></i></strong> pada baris barang yang ingin diedit</li>
                        <li>Ubah data yang ingin diubah</li>
                        <li>Untuk mengganti foto, upload foto baru di field <strong>Foto Barang</strong></li>
                        <li>Klik <strong>Update</strong></li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header py-3">
                    <h5 class="mb-0"><i class="bi bi-trash text-danger me-2"></i>Cara Hapus Barang</h5>
                </div>
                <div class="card-body">
                    <ol>
                        <li>Pada tabel barang, klik tombol <strong class="text-danger"><i class="bi bi-trash"></i></strong>
                            pada baris barang yang ingin dihapus</li>
                        <li>Konfirmasi pada dialog yang muncul</li>
                        <li>Klik <strong>Ya, Hapus!</strong></li>
                    </ol>
                    <div class="alert alert-warning mb-0 mt-2">
                        <small><i class="bi bi-exclamation-triangle me-1"></i> Data yang dihapus tidak dapat
                            dikembalikan.</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header py-3">
                    <h5 class="mb-0"><i class="bi bi-funnel text-info me-2"></i>Cara Filter Barang</h5>
                </div>
                <div class="card-body">
                    <ol>
                        <li>Pada halaman Dashboard Barang, gunakan form filter:</li>
                        <li><strong>Kotak pencarian</strong> - ketik nama barang yang dicari</li>
                        <li><strong>Dropdown kategori</strong> - pilih kategori untuk memfilter</li>
                        <li>Klik tombol <strong class="text-primary">Filter</strong> untuk menerapkan filter</li>
                        <li>Klik tombol <strong>Reset</strong> untuk mengembalikan semua data</li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header py-3">
                    <h5 class="mb-0"><i class="bi bi-tags text-success me-2"></i>Cara Mengelola Kategori</h5>
                </div>
                <div class="card-body">
                    <p><strong>Menambah Kategori:</strong></p>
                    <ol>
                        <li>Buka menu <strong>Kategori</strong></li>
                        <li>Klik tombol <strong class="text-primary">Tambah Kategori</strong></li>
                        <li>Isi nama kategori (wajib) dan deskripsi (opsional)</li>
                        <li>Klik <strong>Simpan</strong></li>
                    </ol>
                    <p><strong>Mengedit/Hapus Kategori:</strong></p>
                    <ol>
                        <li>Gunakan tombol <strong class="text-warning">Edit</strong> atau <strong
                                class="text-danger">Hapus</strong> pada tabel</li>
                    </ol>
                    <div class="alert alert-info mb-0">
                        <small><i class="bi bi-info-circle me-1"></i> Nama kategori harus unik. Menghapus kategori akan
                            menghapus semua barang di dalamnya.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header py-3">
            <h5 class="mb-0"><i class="bi bi-person-badge me-2"></i>Informasi Pembuat</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th style="width: 120px;">Nama</th>
                            <td>: Mochammad Nizar Mahi</td>
                        </tr>
                        <tr>
                            <th>NIM</th>
                            <td>: 2241720185</td>
                        </tr>
                        <tr>
                            <th>Kelas</th>
                            <td>: TI-4F</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th style="width: 120px;">Alamat</th>
                            <td>: jl.Pattimura GG.1 Temas, Kota Batu</td>
                        </tr>
                        <tr>
                            <th>Nomor Telepon</th>
                            <td>: 089682187429</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>: mahinizar7@gmail.com</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
