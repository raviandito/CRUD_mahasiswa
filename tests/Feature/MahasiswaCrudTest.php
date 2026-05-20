<?php

use App\Models\Mahasiswa;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function mahasiswaPayload(array $overrides = []): array
{
    return array_merge([
        'nim' => '2301001',
        'nama' => 'Ravi Pratama',
        'tempat_lahir' => 'Jakarta',
        'email' => 'ravi@example.com',
        'tanggal_lahir' => '2002-05-12',
        'prodi' => 'Teknologi Rekayasa Perangkat Lunak',
        'jk' => 'Laki-laki',
        'alamat' => 'Jl. Merdeka No. 1',
    ], $overrides);
}

test('halaman daftar mahasiswa bisa dibuka', function () {
    $this->get(route('mahasiswa.index'))
        ->assertOk()
        ->assertSee('Data Mahasiswa');
});

test('data mahasiswa valid berhasil disimpan', function () {
    $this->post(route('mahasiswa.store'), mahasiswaPayload())
        ->assertRedirect(route('mahasiswa.index'));

    $this->assertDatabaseHas('mahasiswas', [
        'nim' => '2301001',
        'email' => 'ravi@example.com',
    ]);
});

test('data mahasiswa invalid ditolak', function () {
    $this->post(route('mahasiswa.store'), mahasiswaPayload([
        'nim' => '',
        'email' => 'email-salah',
        'tanggal_lahir' => '',
    ]))
        ->assertSessionHasErrors(['nim', 'email', 'tanggal_lahir']);
});

test('data mahasiswa bisa diupdate', function () {
    $mahasiswa = Mahasiswa::create(mahasiswaPayload());

    $this->put(route('mahasiswa.update', $mahasiswa), mahasiswaPayload([
        'nama' => 'Ravi Saputra',
        'email' => 'ravi.saputra@example.com',
    ]))
        ->assertRedirect(route('mahasiswa.index'));

    $this->assertDatabaseHas('mahasiswas', [
        'id' => $mahasiswa->id,
        'nama' => 'Ravi Saputra',
        'email' => 'ravi.saputra@example.com',
    ]);
});

test('data mahasiswa bisa dihapus', function () {
    $mahasiswa = Mahasiswa::create(mahasiswaPayload());

    $this->delete(route('mahasiswa.destroy', $mahasiswa))
        ->assertRedirect(route('mahasiswa.index'));

    $this->assertDatabaseMissing('mahasiswas', [
        'id' => $mahasiswa->id,
    ]);
});
