
@extends('layouts.app')

@section('title', 'Tambah Lokasi - Inventaris Lab')
@section('page-title', 'Tambah Lokasi')

@section('content')

<div class="container-fluid">
    <h3 class="mb-4">Tambah Lokasi</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('lokasi.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Lokasi</label>
                    <input type="text" name="nama_lokasi"
                           class="form-control"
                           value="{{ old('nama_lokasi') }}"
                           placeholder="Contoh: Laboratorium Komputer"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control"
                              rows="3"
                              placeholder="Masukkan keterangan lokasi">{{ old('keterangan') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Lokasi
                </button>

                <a href="{{ route('lokasi.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>

        </div>
    </div>
</div>

@endsection
