
@extends('layouts.app')

@section('title', 'Edit Kategori - Inventaris Lab')
@section('page-title', 'Edit Kategori')

@section('content')

<div class="container-fluid">
    <h3 class="mb-4">Edit Kategori</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="nama_kategori"
                           class="form-control"
                           value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control"
                              rows="3">{{ old('keterangan', $kategori->keterangan) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Kategori
                </button>

                <a href="{{ route('kategori.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>

        </div>
    </div>
</div>

@endsection
