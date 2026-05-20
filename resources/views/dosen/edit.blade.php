@extends('layouts.app')

@section('title', 'Edit Dosen')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg">
                <div class="card-header bg-dark text-white p-4">
                    <h3 class="mb-0">Edit Data Dosen</h3>
                    <small>Perbarui data {{ $dosen->nama }}</small>
                </div>
{{--  --}}
                <div class="card-body p-4">
                    <form action="{{ route('dosen.update', $dosen) }}" method="POST">
                        @method('PUT')
                        @include('dosen._form')

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-dark">Update Data</button>
                            <a href="{{ route('dosen.index') }}" class="btn btn-outline-dark">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
