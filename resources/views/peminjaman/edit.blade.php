@extends('layouts.app')

@section('title', 'Edit Peminjaman - Inventaris Lab')
@section('page-title', 'Edit Peminjaman Barang')

@section('content')

<div class="container-fluid">
    <h4 class="mb-4">Edit Peminjaman Barang</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card content-card">
        <div class="card-body">
            <form action="{{ route('peminjaman.update', $peminjaman) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Barang</label>
                    <input type="text" class="form-control" value="{{ ($peminjaman->barang->kode_barang ?? '').' - '.($peminjaman->barang->nama_barang ?? '-') }}" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Peminjam</label>
                    <input type="text" name="nama_peminjam" class="form-control" value="{{ old('nama_peminjam', $peminjaman->nama_peminjam) }}" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Jumlah Dipinjam</label>
                        <input type="number" name="jumlah" class="form-control" min="1" value="{{ old('jumlah', $peminjaman->jumlah) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Dipinjam" {{ old('status', $peminjaman->status) === 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                            <option value="Dikembalikan" {{ old('status', $peminjaman->status) === 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" class="form-control" value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam?->format('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Kembali</label>
                        <input type="date" name="tanggal_kembali" class="form-control" value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali?->format('Y-m-d')) }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $peminjaman->keterangan) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Update Peminjaman</button>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

@endsection
