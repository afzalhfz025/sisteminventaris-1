@extends('layouts.app')

@section('title', 'Detail Barang - Inventaris Lab')
@section('page-title', 'Detail Barang')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>{{ $barang->nama_barang }}</h3>
            <p class="text-muted mb-0">Kode: {{ $barang->kode_barang }}</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('barang.edit', $barang) }}" class="btn btn-warning">
                Edit Barang
            </a>
            <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>

    <div class="card content-card mb-4">
        <div class="card-body">
            <h5 class="mb-3">Informasi Barang</h5>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="text-muted small">Kode Barang</div>
                    <div class="fw-semibold">{{ $barang->kode_barang }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted small">Kategori</div>
                    <div class="fw-semibold">{{ $barang->kategori }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted small">Lokasi Saat Ini</div>
                    <div class="fw-semibold">{{ $barang->lokasi }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted small">Jumlah Stok</div>
                    <div class="fw-semibold">{{ $barang->jumlah }} unit</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted small">Kondisi</div>
                    <div class="fw-semibold">{{ $barang->kondisi }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted small">Keterangan</div>
                    <div>{{ $barang->keterangan ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card content-card h-100">
                <div class="card-body">
                    <h5 class="mb-3">Riwayat Mutasi</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Asal</th>
                                    <th>Tujuan</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($barang->mutasis as $mutasi)
                                    <tr>
                                        <td>{{ $mutasi->tanggal_mutasi?->format('d/m/Y') ?? '-' }}</td>
                                        <td>{{ $mutasi->lokasi_asal }}</td>
                                        <td>{{ $mutasi->lokasi_tujuan }}</td>
                                        <td>{{ $mutasi->jumlah }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Belum ada riwayat mutasi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card content-card h-100">
                <div class="card-body">
                    <h5 class="mb-3">Riwayat Peminjaman</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Peminjam</th>
                                    <th>Jumlah</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($barang->peminjamans as $peminjaman)
                                    <tr>
                                        <td>{{ $peminjaman->nama_peminjam }}</td>
                                        <td>{{ $peminjaman->jumlah }}</td>
                                        <td>{{ $peminjaman->tanggal_pinjam?->format('d/m/Y') ?? '-' }}</td>
                                        <td>
                                            <span class="badge {{ $peminjaman->status === 'Dipinjam' ? 'bg-warning text-dark' : 'bg-success' }}">
                                                {{ $peminjaman->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Belum ada riwayat peminjaman.</td>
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
