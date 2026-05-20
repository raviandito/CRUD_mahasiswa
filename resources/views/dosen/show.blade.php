@extends('layouts.app')

@section('title', 'Detail Dosen')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg">
                <div class="card-header bg-dark text-white p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h3 class="mb-0">Detail Dosen</h3>
                        <small>{{ $dosen->nama }}</small>
                    </div>
                    <a href="{{ route('dosen.edit', $dosen) }}" class="btn btn-light">Edit Data</a>
                </div>
{{--  --}}
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th style="width: 220px;">NIDN</th>
                                <td>{{ $dosen->nidn }}</td>
                            </tr>
                            <tr>
                                <th>Nama Dosen</th>
                                <td>{{ $dosen->nama }}</td>
                            </tr>
                            <tr>
                                <th>Tempat Lahir</th>
                                <td>{{ $dosen->tempat_lahir }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Lahir</th>
                                <td>{{ $dosen->tanggal_lahir->format('d-m-Y') }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $dosen->email }}</td>
                            </tr>
                            <tr>
                                <th>Program Studi</th>
                                <td>{{ $dosen->prodi }}</td>
                            </tr>
                            <tr>
                                <th>Jenis Kelamin</th>
                                <td>{{ $dosen->jk }}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>{{ $dosen->alamat }}</td>
                            </tr>
                        </table>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('dosen.index') }}" class="btn btn-outline-dark">Kembali</a>
                        <form action="{{ route('dosen.destroy', $dosen) }}" method="POST" onsubmit="return confirm('Hapus data dosen ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
