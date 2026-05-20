@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg">
                <div class="card-header bg-dark text-white p-4">
                    <h3 class="mb-0">Form Data Mahasiswa</h3>
                    <small>Input data mahasiswa baru</small>
                </div>
{{--  --}}
                <div class="card-body p-4">
                    <form action="{{ route('mahasiswa.store') }}" method="POST">
                        @include('mahasiswa._form')

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-dark">Simpan Data</button>
                            <button type="reset" class="btn btn-outline-secondary">Reset</button>
                            <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-dark">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
