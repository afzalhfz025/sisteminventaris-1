<?php

namespace Database\Factories;

use App\Models\Barang;
use App\Models\Mutasi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Mutasi>
 */
class MutasiFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'barang_id' => Barang::factory(),
            'lokasi_asal' => 'Laboratorium Komputer',
            'lokasi_tujuan' => 'Perpustakaan',
            'jumlah' => 1,
            'tanggal_mutasi' => now()->toDateString(),
            'keterangan' => fake()->optional()->sentence(),
        ];
    }
}
