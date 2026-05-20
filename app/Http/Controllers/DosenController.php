<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DosenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dosens = Dosen::latest()->paginate(10);

        return view('dosen.index', compact('dosens'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dosen.create', [
            'dosen' => new Dosen(),
            'prodiOptions' => $this->prodiOptions(),
            'jkOptions' => $this->jkOptions(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Dosen::create($this->validatedData($request));

        return redirect()
            ->route('dosen.index')
            ->with('success', 'Data dosen berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Dosen $dosen)
    {
        return view('dosen.show', compact('dosen'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dosen $dosen)
    {
        return view('dosen.edit', [
            'dosen' => $dosen,
            'prodiOptions' => $this->prodiOptions(),
            'jkOptions' => $this->jkOptions(),
        ]);
    }
// 
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dosen $dosen)
    {
        $dosen->update($this->validatedData($request, $dosen));

        return redirect()
            ->route('dosen.index')
            ->with('success', 'Data dosen berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dosen $dosen)
    {
        $dosen->delete();

        return redirect()
            ->route('dosen.index')
            ->with('success', 'Data dosen berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Dosen $dosen = null): array
    {
        $dosenId = $dosen?->id;

        return $request->validate([
            'nidn' => [
                'required',
                'string',
                'max:30',
                Rule::unique('dosens', 'nidn')->ignore($dosenId),
            ],
            'nama' => ['required', 'string', 'max:255'],
            'tempat_lahir' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('dosens', 'email')->ignore($dosenId),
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
