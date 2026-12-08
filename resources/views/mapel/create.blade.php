@extends('layouts.master')

@section('title', 'Tambah Mata Pelajaran')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>Tambah Mata Pelajaran</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('mapel.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Kode Mapel</label>
                <input type="text" name="kode_mapel" class="form-control" value="{{ old('kode_mapel') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Mata Pelajaran</label>
                <input type="text" name="nama_mapel" class="form-control" value="{{ old('nama_mapel') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Guru Pengampu</label>
                <select name="guru_id" class="form-select" required>
                    <option value="">Pilih Guru</option>
                    @foreach($guru as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->nama_guru }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('mapel.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection