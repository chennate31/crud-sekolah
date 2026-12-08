@extends('layouts.master')

@section('title', 'Data Siswa')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Data Siswa</h5>
            </div>

            <div class="card-body">
                <h4>Daftar Siswa</h4>

                <ol class="list-group">
                    @forelse ($siswa as $val)
                        <li class="list-group-item">
                            {{ $val }}
                        </li>
                    @empty
                        <div class="alert alert-dark">
                            Tidak ada data..
                        </div>
                    @endforelse
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection