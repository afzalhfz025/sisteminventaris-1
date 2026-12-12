@extends('layouts.app')

@section('title', 'Tambah Mutasi - Inventaris Lab')
@section('page-title', 'Tambah Mutasi Barang')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">Tambah Mutasi Barang</h4>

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
            <form action="{{ route('mutasi.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <select name="barang_id" id="barangSelect" class="form-select" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach ($barangs as $barang)
                            <option value="{{ $barang->id }}"
                                data-lokasi="{{ $barang->lokasi }}"
                                data-stok="{{ $barang->jumlah }}"
                                {{ (string) old('barang_id') === (string) $barang->id ? 'selected' : '' }}>
                                {{ $barang->kode_barang }} - {{ $barang->nama_barang }} (Lokasi: {{ $barang->lokasi }}, Stok: {{ $barang->jumlah }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi Asal</label>
                    <select name="lokasi_asal" id="lokasiAsalSelect" class="form-select" required>
                        <option value="">-- Pilih Lokasi Asal --</option>
                        @foreach ($lokasis as $lokasi)
                            <option value="{{ $lokasi->nama_lokasi }}"
                                {{ old('lokasi_asal') === $lokasi->nama_lokasi ? 'selected' : '' }}>
                                {{ $lokasi->nama_lokasi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi Tujuan</label>
                    <select name="lokasi_tujuan" class="form-select" required>
                        <option value="">-- Pilih Lokasi Tujuan --</option>
                        @foreach ($lokasis as $lokasi)
                            <option value="{{ $lokasi->nama_lokasi }}"
                                {{ old('lokasi_tujuan') === $lokasi->nama_lokasi ? 'selected' : '' }}>
                                {{ $lokasi->nama_lokasi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Barang</label>
                    <input type="number" name="jumlah" id="jumlahInput" class="form-control"
                        min="1" value="{{ old('jumlah', 1) }}" required>
                    <div id="stokInfo" class="form-text">Pilih barang untuk melihat stok tersedia.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Mutasi</label>
                    <input type="date" name="tanggal_mutasi" class="form-control"
                        value="{{ old('tanggal_mutasi', date('Y-m-d')) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('mutasi.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const barangSelect = document.getElementById('barangSelect');
        const lokasiAsalSelect = document.getElementById('lokasiAsalSelect');
        const jumlahInput = document.getElementById('jumlahInput');
        const stokInfo = document.getElementById('stokInfo');

        function syncBarangDetails(forceLokasi) {
            const option = barangSelect.options[barangSelect.selectedIndex];
            if (!option || !option.value) {
                stokInfo.textContent = 'Pilih barang untuk melihat stok tersedia.';
                jumlahInput.removeAttribute('max');
                return;
            }

            const lokasi = option.getAttribute('data-lokasi');
            const stok = option.getAttribute('data-stok');

            if (forceLokasi && lokasi) {
                lokasiAsalSelect.value = lokasi;
            }

            if (stok !== null) {
                jumlahInput.setAttribute('max', stok);
                stokInfo.textContent = 'Lokasi saat ini: ' + lokasi + ' | Stok tersedia: ' + stok + ' unit.';
            }
        }

        barangSelect.addEventListener('change', function () {
            syncBarangDetails(true);
        });

        syncBarangDetails(!lokasiAsalSelect.value);
    });
</script>
@endpush
