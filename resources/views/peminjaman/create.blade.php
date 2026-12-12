@extends('layouts.app')

@section('title', 'Tambah Peminjaman - Inventaris Lab')
@section('page-title', 'Tambah Peminjaman Barang')

@section('content')

<div class="container-fluid">
    <h4 class="mb-4">Tambah Peminjaman Barang</h4>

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
            <form action="{{ route('peminjaman.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Barang</label>
                    <select name="barang_id" id="barangPinjamSelect" class="form-select" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach($barangs as $barang)
                            <option value="{{ $barang->id }}"
                                data-stok="{{ $barang->jumlah }}"
                                {{ (string) old('barang_id') === (string) $barang->id ? 'selected' : '' }}>
                                {{ $barang->kode_barang }} - {{ $barang->nama_barang }} (Stok: {{ $barang->jumlah }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Peminjam</label>
                    <input type="text" name="nama_peminjam" class="form-control" value="{{ old('nama_peminjam') }}" placeholder="Contoh: Budi Santoso" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Dipinjam</label>
                    <input type="number" name="jumlah" id="jumlahPinjamInput" class="form-control" min="1" value="{{ old('jumlah', 1) }}" required>
                    <div id="stokPinjamInfo" class="form-text">Pilih barang untuk melihat stok tersedia.</div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" class="form-control" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Rencana Tanggal Kembali (Opsional)</label>
                        <input type="date" name="tanggal_kembali" class="form-control" value="{{ old('tanggal_kembali') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="3" placeholder="Keperluan peminjaman">{{ old('keterangan') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Peminjaman</button>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const barangSelect = document.getElementById('barangPinjamSelect');
        const jumlahInput = document.getElementById('jumlahPinjamInput');
        const stokInfo = document.getElementById('stokPinjamInfo');

        function updateStokInfo() {
            const option = barangSelect.options[barangSelect.selectedIndex];
            if (!option || !option.value) {
                stokInfo.textContent = 'Pilih barang untuk melihat stok tersedia.';
                jumlahInput.removeAttribute('max');
                return;
            }
            const stok = option.getAttribute('data-stok');
            jumlahInput.setAttribute('max', stok);
            stokInfo.textContent = 'Stok tersedia saat ini: ' + stok + ' unit.';
        }

        barangSelect.addEventListener('change', updateStokInfo);
        updateStokInfo();
    });
</script>
@endpush
