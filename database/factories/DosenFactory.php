<?php

namespace Database\Factories;

use App\Models\Dosen;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Dosen>
 */
class DosenFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nidn' => fake()->unique()->numerify('10########'),
            'nama' => fake()->name(),
            'tempat_lahir' => fake()->city(),
            'email' => fake()->unique()->safeEmail(),
            'tanggal_lahir' => fake()->dateTimeBetween('-60 years', '-28 years')->format('Y-m-d'),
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
