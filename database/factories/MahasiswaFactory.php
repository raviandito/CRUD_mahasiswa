<?php

namespace Database\Factories;

use App\Models\Mahasiswa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Mahasiswa>
 */
class MahasiswaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nim' => fake()->unique()->numerify('241108####'),
            'nama' => fake()->name(),
            'tempat_lahir' => fake()->city(),
            'email' => fake()->unique()->safeEmail(),
            'tanggal_lahir' => fake()->dateTimeBetween('-25 years', '-18 years')->format('Y-m-d'),
            'prodi' => fake()->randomElement($this->prodiOptions()),
            'jk' => fake()->randomElement(['Laki-laki', 'Perempuan']),
            'alamat' => fake()->address(),
        ];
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
}
