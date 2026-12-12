@extends('layouts.app')

@section('title', 'Laporan Inventaris - Inventaris Lab')
@section('page-title', 'Laporan Inventaris')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Laporan Inventaris</h3>
            <p class="text-muted mb-0">Rekapitulasi data barang, mutasi, dan peminjaman</p>
        </div>

        <div class="d-flex gap-2 no-print">
            <button type="button" onclick="window.print()" class="btn btn-primary">
                <i class="bi bi-printer me-1"></i> Cetak Laporan
            </button>
            <a href="{{ route('laporan.export-csv', array_merge(request()->query(), ['jenis' => 'barang'])) }}" class="btn btn-success">
                <i class="bi bi-download me-1"></i> CSV Barang
            </a>
            <a href="{{ route('laporan.export-csv', array_merge(request()->query(), ['jenis' => 'mutasi'])) }}" class="btn btn-outline-success">
                CSV Mutasi
            </a>
            <a href="{{ route('laporan.export-csv', array_merge(request()->query(), ['jenis' => 'peminjaman'])) }}" class="btn btn-outline-success">
                CSV Peminjaman
            </a>
        </div>
    </div>

    <div class="card content-card mb-4 no-print">
        <div class="card-body">
            <form action="{{ route('laporan.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label small">Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="">Semua</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->nama_kategori }}" {{ request('kategori') === $kategori->nama_kategori ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small">Lokasi</label>
                    <select name="lokasi" class="form-select">
                        <option value="">Semua</option>
                        @foreach($lokasis as $lokasi)
                            <option value="{{ $lokasi->nama_lokasi }}" {{ request('lokasi') === $lokasi->nama_lokasi ? 'selected' : '' }}>
                                {{ $lokasi->nama_lokasi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small">Kondisi</label>
                    <select name="kondisi" class="form-select">
                        <option value="">Semua</option>
                        <option value="Baik" {{ request('kondisi') === 'Baik' ? 'selected' : '' }}>Baik</option>
                        <option value="Rusak Ringan" {{ request('kondisi') === 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                        <option value="Rusak Berat" {{ request('kondisi') === 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small">Dari Tanggal</label>
                    <input type="date" name="tanggal_dari" class="form-control" value="{{ request('tanggal_dari') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label small">Sampai Tanggal</label>
                    <input type="date" name="tanggal_sampai" class="form-control" value="{{ request('tanggal_sampai') }}">
                </div>

                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>

                <div class="col-md-1">
                    <a href="{{ route('laporan.index') }}" class="btn btn-secondary w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <h6 class="text-muted">Total Unit Barang</h6>
                <h3 class="fw-bold mb-0">{{ $ringkasan['total_unit'] }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <h6 class="text-muted">Jenis Barang</h6>
                <h3 class="fw-bold mb-0">{{ $ringkasan['total_jenis'] }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <h6 class="text-muted">Jumlah Mutasi</h6>
                <h3 class="fw-bold mb-0">{{ $ringkasan['total_mutasi'] }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <h6 class="text-muted">Peminjaman Aktif</h6>
                <h3 class="fw-bold mb-0">{{ $ringkasan['peminjaman_aktif'] }}</h3>
            </div>
        </div>
    </div>

    <div class="card content-card mb-4">
        <div class="card-body">
            <h5 class="mb-3">Laporan Data Barang</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Jumlah</th>
                            <th>Kondisi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($barangs as $barang)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $barang->kode_barang }}</td>
                                <td>{{ $barang->nama_barang }}</td>
                                <td>{{ $barang->kategori }}</td>
                                <td>{{ $barang->lokasi }}</td>
                                <td>{{ $barang->jumlah }}</td>
                                <td>{{ $barang->kondisi }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data barang sesuai filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card content-card mb-4">
        <div class="card-body">
            <h5 class="mb-3">Laporan Mutasi Barang</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Barang</th>
                            <th>Asal</th>
                            <th>Tujuan</th>
                            <th>Jumlah</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mutasis as $mutasi)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $mutasi->barang->nama_barang ?? '-' }}</td>
                                <td>{{ $mutasi->lokasi_asal }}</td>
                                <td>{{ $mutasi->lokasi_tujuan }}</td>
                                <td>{{ $mutasi->jumlah }}</td>
                                <td>{{ $mutasi->tanggal_mutasi?->format('d/m/Y') ?? '-' }}</td>
                                <td>{{ $mutasi->keterangan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data mutasi sesuai filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card content-card">
        <div class="card-body">
            <h5 class="mb-3">Laporan Peminjaman Barang</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Barang</th>
                            <th>Peminjam</th>
                            <th>Jumlah</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamans as $peminjaman)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $peminjaman->barang->nama_barang ?? '-' }}</td>
                                <td>{{ $peminjaman->nama_peminjam }}</td>
                                <td>{{ $peminjaman->jumlah }}</td>
                                <td>{{ $peminjaman->tanggal_pinjam?->format('d/m/Y') ?? '-' }}</td>
                                <td>{{ $peminjaman->tanggal_kembali?->format('d/m/Y') ?? '-' }}</td>
                                <td>{{ $peminjaman->status }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data peminjaman sesuai filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection
