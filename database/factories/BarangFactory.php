<?php

namespace Database\Factories;

use App\Models\Barang;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Barang>
 */
class BarangFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode_barang' => 'BRG-'.fake()->unique()->numerify('####'),
            'nama_barang' => fake()->words(3, true),
            'kategori' => fake()->randomElement(['Elektronik', 'Furnitur', 'Alat Laboratorium']),
            'lokasi' => fake()->randomElement(['Laboratorium Komputer', 'Ruang Guru', 'Perpustakaan']),
            'jumlah' => fake()->numberBetween(1, 20),
            'kondisi' => fake()->randomElement(['Baik', 'Rusak Ringan', 'Rusak Berat']),
            'keterangan' => fake()->optional()->sentence(),
        ];
    }
}
