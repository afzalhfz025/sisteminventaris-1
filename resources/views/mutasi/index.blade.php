@extends('layouts.app')

@section('title', 'Mutasi Barang - Inventaris Lab')
@section('page-title', 'Mutasi Barang')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Mutasi Barang</h3>
            <p class="text-muted mb-0">Riwayat perpindahan lokasi barang inventaris</p>
        </div>

        <a href="{{ route('mutasi.create') }}" class="btn btn-primary">
            + Tambah Mutasi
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

            <form action="{{ route('mutasi.index') }}" method="GET" class="row g-2 mb-3">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control" placeholder="Cari barang, kode, lokasi asal, atau tujuan..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Cari</button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('mutasi.index') }}" class="btn btn-secondary w-100">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Lokasi Asal</th>
                            <th>Lokasi Tujuan</th>
                            <th>Jumlah</th>
                            <th>Tanggal Mutasi</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($mutasis as $mutasi)
                        <tr>
                            <td>{{ $loop->iteration + ($mutasis->currentPage() - 1) * $mutasis->perPage() }}</td>
                            <td>
                                @if($mutasi->barang)
                                    <a href="{{ route('barang.show', $mutasi->barang) }}" class="text-decoration-none fw-semibold">
                                        {{ $mutasi->barang->nama_barang }}
                                    </a>
                                    <div class="text-muted small">{{ $mutasi->barang->kode_barang }}</div>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $mutasi->lokasi_asal }}</td>
                            <td>{{ $mutasi->lokasi_tujuan }}</td>
                            <td>{{ $mutasi->jumlah }}</td>
                            <td>{{ $mutasi->tanggal_mutasi?->format('d/m/Y') ?? '-' }}</td>
                            <td>{{ $mutasi->keterangan ?? '-' }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('mutasi.edit', $mutasi) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('mutasi.destroy', $mutasi) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus riwayat mutasi ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada riwayat mutasi barang.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $mutasis->links() }}

        </div>
    </div>

</div>

@endsection
