@extends('layouts.master')

@section('title', 'Edit Mata Pelajaran')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>Edit Mata Pelajaran</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('mapel.update', $mapel->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Kode Mapel</label>
                <input type="text" name="kode_mapel" class="form-control" value="{{ old('kode_mapel', $mapel->kode_mapel) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Mata Pelajaran</label>
                <input type="text" name="nama_mapel" class="form-control" value="{{ old('nama_mapel', $mapel->nama_mapel) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Guru Pengampu</label>
                <select name="guru_id" class="form-select" required>
                    @foreach($guru as $item)
                        <option value="{{ $item->id }}" {{ old('guru_id', $mapel->guru_id) == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_guru }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('mapel.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection