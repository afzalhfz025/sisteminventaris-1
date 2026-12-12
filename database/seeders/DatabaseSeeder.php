<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Mutasi;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@inventaris.test'],
            [
                'name' => 'Administrator',
                'role' => 'Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'petugas@inventaris.test'],
            [
                'name' => 'Petugas Lab',
                'role' => 'Petugas',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        $kategoris = [
            ['nama_kategori' => 'Elektronik', 'keterangan' => 'Perangkat komputer, proyektor, dan alat elektronik lab'],
            ['nama_kategori' => 'Furnitur', 'keterangan' => 'Meja, kursi, lemari, dan perlengkapan ruangan'],
            ['nama_kategori' => 'Alat Laboratorium', 'keterangan' => 'Peralatan praktikum dan pengukuran'],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::query()->firstOrCreate(
                ['nama_kategori' => $kategori['nama_kategori']],
                ['keterangan' => $kategori['keterangan']],
            );
        }

        $lokasis = [
            ['nama_lokasi' => 'Laboratorium Komputer', 'keterangan' => 'Gedung A Lantai 2'],
            ['nama_lokasi' => 'Ruang Guru', 'keterangan' => 'Gedung A Lantai 1'],
            ['nama_lokasi' => 'Perpustakaan', 'keterangan' => 'Gedung B Lantai 1'],
            ['nama_lokasi' => 'Gudang Inventaris', 'keterangan' => 'Gedung C Lantai 1'],
        ];

        foreach ($lokasis as $lokasi) {
            Lokasi::query()->firstOrCreate(
                ['nama_lokasi' => $lokasi['nama_lokasi']],
                ['keterangan' => $lokasi['keterangan']],
            );
        }

        $barangs = [
            [
                'kode_barang' => 'BRG001',
                'nama_barang' => 'Komputer Desktop Dell OptiPlex',
                'kategori' => 'Elektronik',
                'lokasi' => 'Laboratorium Komputer',
                'jumlah' => 20,
                'kondisi' => 'Baik',
                'keterangan' => 'Unit praktikum utama lab komputer',
            ],
            [
                'kode_barang' => 'BRG002',
                'nama_barang' => 'Proyektor Epson EB-X500',
                'kategori' => 'Elektronik',
                'lokasi' => 'Ruang Guru',
                'jumlah' => 4,
                'kondisi' => 'Baik',
                'keterangan' => 'Proyektor presentasi ruang rapat & kelas',
            ],
            [
                'kode_barang' => 'BRG003',
                'nama_barang' => 'Kursi Lab Ergonomis',
                'kategori' => 'Furnitur',
                'lokasi' => 'Laboratorium Komputer',
                'jumlah' => 25,
                'kondisi' => 'Rusak Ringan',
                'keterangan' => 'Beberapa hidrolik kursi perlu servis',
            ],
            [
                'kode_barang' => 'BRG004',
                'nama_barang' => 'Mikroskop Binokuler',
                'kategori' => 'Alat Laboratorium',
                'lokasi' => 'Gudang Inventaris',
                'jumlah' => 3,
                'kondisi' => 'Rusak Berat',
                'keterangan' => 'Lensa objektif retak, menunggu perbaikan',
            ],
        ];

        foreach ($barangs as $barang) {
            Barang::query()->firstOrCreate(
                ['kode_barang' => $barang['kode_barang']],
                $barang,
            );
        }

        $proyektor = Barang::query()->where('kode_barang', 'BRG002')->first();

        if ($proyektor && ! Mutasi::query()->exists()) {
            Mutasi::query()->create([
                'barang_id' => $proyektor->id,
                'lokasi_asal' => 'Gudang Inventaris',
                'lokasi_tujuan' => 'Ruang Guru',
                'jumlah' => 2,
                'tanggal_mutasi' => now()->subDays(3)->toDateString(),
                'keterangan' => 'Distribusi proyektor untuk ruang guru',
            ]);
        }

        $komputer = Barang::query()->where('kode_barang', 'BRG001')->first();

        if ($komputer && ! Peminjaman::query()->exists()) {
            Peminjaman::query()->create([
                'barang_id' => $komputer->id,
                'nama_peminjam' => 'Budi Santoso',
                'jumlah' => 1,
                'tanggal_pinjam' => now()->subDays(1)->toDateString(),
                'tanggal_kembali' => null,
                'status' => 'Dipinjam',
                'keterangan' => 'Keperluan workshop jaringan',
            ]);
        }
    }
}
