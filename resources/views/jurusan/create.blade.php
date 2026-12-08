@extends('layouts.master')

@section('title', 'Tambah Jurusan')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>Tambah Data Jurusan</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('jurusan.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Kode Jurusan</label>
                <input type="text" name="kode_jurusan" class="form-control" value="{{ old('kode_jurusan') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Jurusan</label>
                <input type="text" name="nama_jurusan" class="form-control" value="{{ old('nama_jurusan') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control">{{ old('deskripsi') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('jurusan.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection