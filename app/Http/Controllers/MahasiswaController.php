<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mahasiswas = Mahasiswa::latest()->paginate(10);

        return view('mahasiswa.index', compact('mahasiswas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mahasiswa.create', [
            'mahasiswa' => new Mahasiswa(),
            'prodiOptions' => $this->prodiOptions(),
            'jkOptions' => $this->jkOptions(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Mahasiswa::create($this->validatedData($request));

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }
// 
    /**
     * Display the specified resource.
     */
    public function show(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', [
            'mahasiswa' => $mahasiswa,
            'prodiOptions' => $this->prodiOptions(),
            'jkOptions' => $this->jkOptions(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $mahasiswa->update($this->validatedData($request, $mahasiswa));

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Mahasiswa $mahasiswa = null): array
    {
        $mahasiswaId = $mahasiswa?->id;

        return $request->validate([
            'nim' => [
                'required',
                'string',
                'max:30',
                Rule::unique('mahasiswas', 'nim')->ignore($mahasiswaId),
            ],
            'nama' => ['required', 'string', 'max:255'],
            'tempat_lahir' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('mahasiswas', 'email')->ignore($mahasiswaId),
            ],
            'tanggal_lahir' => ['required', 'date'],
            'prodi' => ['required', Rule::in($this->prodiOptions())],
            'jk' => ['required', Rule::in($this->jkOptions())],
            'alamat' => ['required', 'string'],
        ]);
    }

    private function prodiOptions(): array
    {
        return [
            'Teknologi Rekayasa Perangkat Lunak',
            'Sistem Informasi',
            'Manajemen Informatika',
            'Teknik Komputer',
        ];
    }

    private function jkOptions(): array
    {
        return [
            'Laki-laki',
            'Perempuan',
        ];
    }
}
