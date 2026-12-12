@extends('layouts.app')

@section('title', 'Peminjaman Barang - Inventaris Lab')
@section('page-title', 'Peminjaman Barang')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Peminjaman Barang</h3>
            <p class="text-muted mb-0">Kelola transaksi peminjaman dan pengembalian barang</p>
        </div>

        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
            + Tambah Peminjaman
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card content-card">
        <div class="card-body">

            <form action="{{ route('peminjaman.index') }}" method="GET" class="row g-2 mb-3">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control" placeholder="Cari peminjam, kode, atau nama barang..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="Dipinjam" {{ request('status') === 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="Dikembalikan" {{ request('status') === 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Cari</button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary w-100">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Barang</th>
                            <th>Peminjam</th>
                            <th>Jumlah</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($peminjamans as $peminjaman)
                        <tr>
                            <td>{{ $loop->iteration + ($peminjamans->currentPage() - 1) * $peminjamans->perPage() }}</td>
                            <td>
                                @if($peminjaman->barang)
                                    <a href="{{ route('barang.show', $peminjaman->barang) }}" class="text-decoration-none fw-semibold">
                                        {{ $peminjaman->barang->nama_barang }}
                                    </a>
                                    <div class="text-muted small">{{ $peminjaman->barang->kode_barang }}</div>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $peminjaman->nama_peminjam }}</td>
                            <td>{{ $peminjaman->jumlah }}</td>
                            <td>{{ $peminjaman->tanggal_pinjam?->format('d/m/Y') ?? '-' }}</td>
                            <td>{{ $peminjaman->tanggal_kembali?->format('d/m/Y') ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $peminjaman->status === 'Dipinjam' ? 'bg-warning text-dark' : 'bg-success' }}">
                                    {{ $peminjaman->status }}
                                </span>
                            </td>
                            <td class="text-nowrap">
                                @if($peminjaman->status === 'Dipinjam')
                                    <form action="{{ route('peminjaman.kembalikan', $peminjaman) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Tandai barang sudah dikembalikan?')">
                                            Kembalikan
                                        </button>
                                    </form>
                                @endif

                                <a href="{{ route('peminjaman.edit', $peminjaman) }}" class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('peminjaman.destroy', $peminjaman) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data peminjaman ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada data peminjaman barang.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $peminjamans->links() }}

        </div>
    </div>

</div>

@endsection
