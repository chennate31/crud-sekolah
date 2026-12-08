@extends('layouts.master')

@section('title', 'Tambah Kelas')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>Tambah Data Kelas</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('kelas.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Kelas</label>
                <input type="text" name="nama_kelas" class="form-control" value="{{ old('nama_kelas') }}" placeholder="Contoh: XI RPL 1" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Wali Kelas</label>
                <select name="guru_id" class="form-select" required>
                    <option value="">Pilih Wali Kelas</option>
                    @foreach($guru as $item)
                        <option value="{{ $item->id }}" {{ old('guru_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_guru }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Jurusan</label>
                <select name="jurusan_id" class="form-select" required>
                    <option value="">Pilih Jurusan</option>
                    @foreach($jurusan as $item)
                        <option value="{{ $item->id }}" {{ old('jurusan_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_jurusan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection