@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg">
                <div class="card-header bg-dark text-white p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h3 class="mb-0">Detail Mahasiswa</h3>
                        <small>{{ $mahasiswa->nama }}</small>
                    </div>
                    <a href="{{ route('mahasiswa.edit', $mahasiswa) }}" class="btn btn-light">Edit Data</a>
                </div>
{{--  --}}
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th style="width: 220px;">NIM</th>
                                <td>{{ $mahasiswa->nim }}</td>
                            </tr>
                            <tr>
                                <th>Nama Mahasiswa</th>
                                <td>{{ $mahasiswa->nama }}</td>
                            </tr>
                            <tr>
                                <th>Tempat Lahir</th>
                                <td>{{ $mahasiswa->tempat_lahir }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Lahir</th>
                                <td>{{ $mahasiswa->tanggal_lahir->format('d-m-Y') }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $mahasiswa->email }}</td>
                            </tr>
                            <tr>
                                <th>Program Studi</th>
                                <td>{{ $mahasiswa->prodi }}</td>
                            </tr>
                            <tr>
                                <th>Jenis Kelamin</th>
                                <td>{{ $mahasiswa->jk }}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>{{ $mahasiswa->alamat }}</td>
                            </tr>
                        </table>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-dark">Kembali</a>
                        <form action="{{ route('mahasiswa.destroy', $mahasiswa) }}" method="POST" onsubmit="return confirm('Hapus data mahasiswa ini?')">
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
