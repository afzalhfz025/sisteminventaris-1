<?php

namespace Database\Factories;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Peminjaman>
 */
class PeminjamanFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'barang_id' => Barang::factory(),
            'nama_peminjam' => fake()->name(),
            'jumlah' => 1,
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_kembali' => null,
            'status' => 'Dipinjam',
            'keterangan' => fake()->optional()->sentence(),
        ];
    }

    public function dikembalikan(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'Dikembalikan',
            'tanggal_kembali' => now()->toDateString(),
        ]);
    }
}
