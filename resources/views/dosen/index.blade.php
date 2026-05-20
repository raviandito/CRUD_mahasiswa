@extends('layouts.app')

@section('title', 'Data Dosen')

@section('content')
    <div class="card shadow-lg">
        <div class="card-header bg-dark text-white p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h3 class="mb-0">Data Dosen</h3>
                <small>Kelola data dosen</small>
            </div>
            <a href="{{ route('dosen.create') }}" class="btn btn-light">Tambah Dosen</a>
        </div>
{{--  --}}
        <div class="card-body p-4">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIDN</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Prodi</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dosens as $dosen)
                            <tr>
                                <td>{{ $dosens->firstItem() + $loop->index }}</td>
                                <td>{{ $dosen->nidn }}</td>
                                <td>{{ $dosen->nama }}</td>
                                <td>{{ $dosen->email }}</td>
                                <td>{{ $dosen->prodi }}</td>
                                <td>
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('dosen.show', $dosen) }}" class="btn btn-sm btn-outline-dark">Lihat</a>
                                        <a href="{{ route('dosen.edit', $dosen) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('dosen.destroy', $dosen) }}" method="POST" onsubmit="return confirm('Hapus data dosen ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data dosen.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $dosens->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
