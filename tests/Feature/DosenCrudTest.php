<?php

use App\Models\Dosen;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function dosenPayload(array $overrides = []): array
{
    return array_merge([
        'nidn' => '1020304050',
        'nama' => 'Budi Santoso',
        'tempat_lahir' => 'Padang',
        'email' => 'budi@example.com',
        'tanggal_lahir' => '1985-08-17',
        'prodi' => 'Teknologi Rekayasa Perangkat Lunak',
        'jk' => 'Laki-laki',
        'alamat' => 'Jl. Pendidikan No. 10',
    ], $overrides);
}

test('halaman daftar dosen bisa dibuka', function () {
    $this->get(route('dosen.index'))
        ->assertOk()
        ->assertSee('Data Dosen');
});

test('data dosen valid berhasil disimpan', function () {
    $this->post(route('dosen.store'), dosenPayload())
        ->assertRedirect(route('dosen.index'));

    $this->assertDatabaseHas('dosens', [
        'nidn' => '1020304050',
        'email' => 'budi@example.com',
    ]);
});

test('data dosen invalid ditolak', function () {
    $this->post(route('dosen.store'), dosenPayload([
        'nidn' => '',
        'email' => 'email-salah',
        'tanggal_lahir' => '',
    ]))
        ->assertSessionHasErrors(['nidn', 'email', 'tanggal_lahir']);
});

test('data dosen bisa diupdate', function () {
    $dosen = Dosen::create(dosenPayload());

    $this->put(route('dosen.update', $dosen), dosenPayload([
        'nama' => 'Budi Saputra',
        'email' => 'budi.saputra@example.com',
    ]))
        ->assertRedirect(route('dosen.index'));

    $this->assertDatabaseHas('dosens', [
        'id' => $dosen->id,
        'nama' => 'Budi Saputra',
        'email' => 'budi.saputra@example.com',
    ]);
});

test('data dosen bisa dihapus', function () {
    $dosen = Dosen::create(dosenPayload());

    $this->delete(route('dosen.destroy', $dosen))
        ->assertRedirect(route('dosen.index'));

    $this->assertDatabaseMissing('dosens', [
        'id' => $dosen->id,
    ]);
});
