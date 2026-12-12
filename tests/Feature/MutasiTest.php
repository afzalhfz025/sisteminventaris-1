<?php

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Mutasi;
use App\Models\User;

test('full mutasi moves entire barang to destination lokasi', function (): void {
    $user = User::factory()->create();
    $kategori = Kategori::factory()->create(['nama_kategori' => 'Elektronik']);
    $asal = Lokasi::factory()->create(['nama_lokasi' => 'Lab Komputer']);
    $tujuan = Lokasi::factory()->create(['nama_lokasi' => 'Perpustakaan']);
    $barang = Barang::factory()->create([
        'kode_barang' => 'BRG-010',
        'nama_barang' => 'Switch Cisco',
        'kategori' => $kategori->nama_kategori,
        'lokasi' => $asal->nama_lokasi,
        'jumlah' => 5,
        'kondisi' => 'Baik',
    ]);

    $this->actingAs($user)
        ->post(route('mutasi.store'), [
            'barang_id' => $barang->id,
            'lokasi_asal' => $asal->nama_lokasi,
            'lokasi_tujuan' => $tujuan->nama_lokasi,
            'jumlah' => 5,
            'tanggal_mutasi' => '2026-12-12',
            'keterangan' => 'Pindah seluruh unit',
        ])
        ->assertRedirect(route('mutasi.index'));

    expect($barang->fresh())
        ->lokasi->toBe('Perpustakaan')
        ->jumlah->toBe(5);

    $this->assertDatabaseHas('mutasis', [
        'barang_id' => $barang->id,
        'lokasi_asal' => 'Lab Komputer',
        'lokasi_tujuan' => 'Perpustakaan',
        'jumlah' => 5,
    ]);
});

test('partial mutasi splits stock between origin and destination lokasi', function (): void {
    $user = User::factory()->create();
    $kategori = Kategori::factory()->create(['nama_kategori' => 'Elektronik']);
    $asal = Lokasi::factory()->create(['nama_lokasi' => 'Lab Komputer']);
    $tujuan = Lokasi::factory()->create(['nama_lokasi' => 'Ruang Guru']);
    $barang = Barang::factory()->create([
        'kode_barang' => 'BRG-020',
        'nama_barang' => 'Laptop Lenovo',
        'kategori' => $kategori->nama_kategori,
        'lokasi' => $asal->nama_lokasi,
        'jumlah' => 10,
        'kondisi' => 'Baik',
    ]);

    $this->actingAs($user)
        ->post(route('mutasi.store'), [
            'barang_id' => $barang->id,
            'lokasi_asal' => $asal->nama_lokasi,
            'lokasi_tujuan' => $tujuan->nama_lokasi,
            'jumlah' => 3,
            'tanggal_mutasi' => '2026-12-12',
            'keterangan' => 'Mutasi sebagian',
        ])
        ->assertRedirect(route('mutasi.index'));

    expect($barang->fresh())
        ->lokasi->toBe('Lab Komputer')
        ->jumlah->toBe(7);

    $this->assertDatabaseHas('barangs', [
        'nama_barang' => 'Laptop Lenovo',
        'lokasi' => 'Ruang Guru',
        'jumlah' => 3,
    ]);
});

test('mutasi fails when jumlah exceeds stock or lokasi_asal mismatches barang lokasi', function (): void {
    $user = User::factory()->create();
    $asal = Lokasi::factory()->create(['nama_lokasi' => 'Lab Komputer']);
    $salah = Lokasi::factory()->create(['nama_lokasi' => 'Gudang']);
    $tujuan = Lokasi::factory()->create(['nama_lokasi' => 'Perpustakaan']);
    $barang = Barang::factory()->create([
        'lokasi' => $asal->nama_lokasi,
        'jumlah' => 4,
    ]);

    $this->actingAs($user)
        ->post(route('mutasi.store'), [
            'barang_id' => $barang->id,
            'lokasi_asal' => $asal->nama_lokasi,
            'lokasi_tujuan' => $tujuan->nama_lokasi,
            'jumlah' => 9,
            'tanggal_mutasi' => '2026-12-12',
        ])
        ->assertSessionHasErrors('jumlah');

    $this->actingAs($user)
        ->post(route('mutasi.store'), [
            'barang_id' => $barang->id,
            'lokasi_asal' => $salah->nama_lokasi,
            'lokasi_tujuan' => $tujuan->nama_lokasi,
            'jumlah' => 2,
            'tanggal_mutasi' => '2026-12-12',
        ])
        ->assertSessionHasErrors('lokasi_asal');

    expect(Mutasi::query()->count())->toBe(0);
});
