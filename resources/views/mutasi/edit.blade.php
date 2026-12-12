@extends('layouts.app')

@section('title', 'Edit Mutasi - Inventaris Lab')
@section('page-title', 'Edit Mutasi Barang')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">Edit Mutasi Barang</h4>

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
            <form action="{{ route('mutasi.update', $mutasi) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Barang</label>
                        <input type="text" class="form-control" value="{{ $mutasi->barang->nama_barang ?? '-' }}" disabled>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Lokasi Asal</label>
                        <input type="text" class="form-control" value="{{ $mutasi->lokasi_asal }}" disabled>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Lokasi Tujuan</label>
                        <input type="text" class="form-control" value="{{ $mutasi->lokasi_tujuan }}" disabled>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Dimutasi</label>
                    <input type="text" class="form-control" value="{{ $mutasi->jumlah }} unit" disabled>
                    <div class="form-text">Perubahan stok hanya dilakukan saat pencatatan mutasi baru untuk menjaga konsistensi inventaris.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Mutasi</label>
                    <input type="date" name="tanggal_mutasi" class="form-control"
                        value="{{ old('tanggal_mutasi', $mutasi->tanggal_mutasi?->format('Y-m-d')) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $mutasi->keterangan) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('mutasi.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
