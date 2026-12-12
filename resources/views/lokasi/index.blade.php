@extends('layouts.app')

@section('title', 'Lokasi Barang - Inventaris Lab')
@section('page-title', 'Lokasi Barang')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Lokasi Barang</h3>
            <p class="text-muted mb-0">Kelola lokasi penyimpanan inventaris</p>
        </div>

        <a href="{{ route('lokasi.create') }}" class="btn btn-primary">
            + Tambah Lokasi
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

            <form action="{{ route('lokasi.index') }}" method="GET" class="row g-2 mb-3">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama atau keterangan lokasi..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Cari</button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('lokasi.index') }}" class="btn btn-secondary w-100">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Lokasi</th>
                            <th>Jumlah Barang</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($lokasis as $lokasi)
                        <tr>
                            <td>{{ $loop->iteration + ($lokasis->currentPage() - 1) * $lokasis->perPage() }}</td>
                            <td>{{ $lokasi->nama_lokasi }}</td>
                            <td>{{ $lokasi->barangs_count }}</td>
                            <td>{{ $lokasi->keterangan ?? '-' }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('lokasi.edit', $lokasi) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('lokasi.destroy', $lokasi) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus lokasi ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada lokasi barang.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $lokasis->links() }}

        </div>
    </div>

</div>

@endsection
