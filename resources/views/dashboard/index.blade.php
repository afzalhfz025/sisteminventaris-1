@extends('layouts.app')

@section('title', 'Dashboard - Inventaris Lab')
@section('page-title', 'Dashboard')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3>Dashboard</h3>
        <p class="text-muted">Ringkasan sistem informasi inventaris barang</p>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-4 col-lg-2">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="text-muted mb-0">Total Unit</h6>
                    <span class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-boxes"></i>
                    </span>
                </div>
                <h2 class="fw-bold mb-1">{{ $totalBarang }}</h2>
                <small class="text-muted">Seluruh unit barang</small>
            </div>
        </div>

        <div class="col-md-4 col-lg-2">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="text-muted mb-0">Jenis Barang</h6>
                    <span class="stat-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-box-seam"></i>
                    </span>
                </div>
                <h2 class="fw-bold mb-1">{{ $jumlahJenis }}</h2>
                <small class="text-muted">Jumlah data barang</small>
            </div>
        </div>

        <div class="col-md-4 col-lg-2">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="text-muted mb-0">Kondisi Baik</h6>
                    <span class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-check-circle"></i>
                    </span>
                </div>
                <h2 class="fw-bold mb-1">{{ $barangBaik }}</h2>
                <small class="text-muted">Jenis kondisi baik</small>
            </div>
        </div>

        <div class="col-md-4 col-lg-2">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="text-muted mb-0">Barang Rusak</h6>
                    <span class="stat-icon bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-exclamation-triangle"></i>
                    </span>
                </div>
                <h2 class="fw-bold mb-1">{{ $barangRusak }}</h2>
                <small class="text-muted">Rusak ringan & berat</small>
            </div>
        </div>

        <div class="col-md-4 col-lg-2">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="text-muted mb-0">Dipinjam</h6>
                    <span class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-clipboard-check"></i>
                    </span>
                </div>
                <h2 class="fw-bold mb-1">{{ $peminjamanAktif }}</h2>
                <small class="text-muted">Transaksi aktif</small>
            </div>
        </div>

        <div class="col-md-4 col-lg-2">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="text-muted mb-0">Total Mutasi</h6>
                    <span class="stat-icon bg-secondary bg-opacity-10 text-secondary">
                        <i class="bi bi-arrow-left-right"></i>
                    </span>
                </div>
                <h2 class="fw-bold mb-1">{{ $totalMutasi }}</h2>
                <small class="text-muted">Riwayat perpindahan</small>
            </div>
        </div>

    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card content-card h-100">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Data Barang Terbaru</h5>
                        <a href="{{ route('barang.index') }}" class="btn btn-primary btn-sm">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama Barang</th>
                                    <th>Lokasi</th>
                                    <th>Jumlah</th>
                                    <th>Kondisi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($barangTerbaru as $barang)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <a href="{{ route('barang.show', $barang) }}" class="text-decoration-none fw-semibold">
                                            {{ $barang->kode_barang }}
                                        </a>
                                    </td>
                                    <td>{{ $barang->nama_barang }}</td>
                                    <td>{{ $barang->lokasi }}</td>
                                    <td>{{ $barang->jumlah }}</td>
                                    <td>
                                        @php
                                            $badgeClass = match($barang->kondisi) {
                                                'Baik' => 'bg-success',
                                                'Rusak Ringan' => 'bg-warning text-dark',
                                                default => 'bg-danger',
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ $barang->kondisi }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        Belum ada data barang.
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
            <div class="card content-card h-100">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Peminjaman Aktif</h5>
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-primary btn-sm">
                            Kelola
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Peminjam</th>
                                    <th>Barang</th>
                                    <th>Jml</th>
                                    <th>Tgl Pinjam</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($peminjamanTerbaru as $peminjaman)
                                <tr>
                                    <td>{{ $peminjaman->nama_peminjam }}</td>
                                    <td>{{ $peminjaman->barang->nama_barang ?? '-' }}</td>
                                    <td>{{ $peminjaman->jumlah }}</td>
                                    <td>{{ $peminjaman->tanggal_pinjam?->format('d/m/Y') ?? '-' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">
                                        Tidak ada peminjaman aktif.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>

@endsection
