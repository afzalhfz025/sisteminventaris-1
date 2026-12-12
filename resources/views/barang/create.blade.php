@extends('layouts.app')

@section('title', 'Tambah Barang - Inventaris Lab')
@section('page-title', 'Tambah Barang')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3>Tambah Barang</h3>
        <p class="text-muted">Masukkan informasi barang inventaris</p>
    </div>

    <div class="card content-card">
        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($kategoris->isEmpty() || $lokasis->isEmpty())
                <div class="alert alert-warning">
                    Pastikan data
                    @if($kategoris->isEmpty())
                        <a href="{{ route('kategori.create') }}" class="alert-link">Kategori</a>
                    @endif
                    @if($kategoris->isEmpty() && $lokasis->isEmpty())
                        dan
                    @endif
                    @if($lokasis->isEmpty())
                        <a href="{{ route('lokasi.create') }}" class="alert-link">Lokasi</a>
                    @endif
                    sudah tersedia sebelum menambahkan barang.
                </div>
            @endif

            <form action="{{ route('barang.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Kode Barang</label>
                    <input type="text" name="kode_barang"
                           class="form-control"
                           value="{{ old('kode_barang') }}"
                           placeholder="Contoh: BRG001" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang"
                           class="form-control"
                           value="{{ old('nama_barang') }}"
                           placeholder="Masukkan nama barang" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->nama_kategori }}"
                                {{ old('kategori') === $kategori->nama_kategori ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi</label>
                    <select name="lokasi" class="form-select" required>
                        <option value="">-- Pilih Lokasi --</option>
                        @foreach($lokasis as $lokasi)
                            <option value="{{ $lokasi->nama_lokasi }}"
                                {{ old('lokasi') === $lokasi->nama_lokasi ? 'selected' : '' }}>
                                {{ $lokasi->nama_lokasi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah"
                           class="form-control"
                           value="{{ old('jumlah', 0) }}"
                           min="0" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kondisi Barang</label>
                    <select name="kondisi" class="form-select" required>
                        <option value="">-- Pilih Kondisi --</option>
                        <option value="Baik" {{ old('kondisi') === 'Baik' ? 'selected' : '' }}>Baik</option>
                        <option value="Rusak Ringan" {{ old('kondisi') === 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                        <option value="Rusak Berat" {{ old('kondisi') === 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control"
                              rows="3"
                              placeholder="Keterangan tambahan">{{ old('keterangan') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Barang
                </button>

                <a href="{{ route('barang.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
