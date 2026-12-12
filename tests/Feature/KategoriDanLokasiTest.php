<?php

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Mutasi;
use App\Models\User;

test('updating kategori name cascades to barangs and blocks deletion when in use', function (): void {
    $user = User::factory()->create();
    $kategori = Kategori::factory()->create(['nama_kategori' => 'Elektronik']);
    $lokasi = Lokasi::factory()->create(['nama_lokasi' => 'Lab A']);
    $barang = Barang::factory()->create([
        'kategori' => $kategori->nama_kategori,
        'lokasi' => $lokasi->nama_lokasi,
    ]);

    $this->actingAs($user)
        ->put(route('kategori.update', $kategori), [
            'nama_kategori' => 'Perangkat Elektronik',
            'keterangan' => 'Updated',
        ])
        ->assertRedirect(route('kategori.index'));

    expect($barang->fresh()->kategori)->toBe('Perangkat Elektronik');

    $this->actingAs($user)
        ->delete(route('kategori.destroy', $kategori))
        ->assertRedirect(route('kategori.index'))
        ->assertSessionHasErrors('kategori');

    $this->assertModelExists($kategori);
});

test('updating lokasi name cascades to barangs and mutasis and blocks deletion when in use', function (): void {
    $user = User::factory()->create();
    $kategori = Kategori::factory()->create(['nama_kategori' => 'Furnitur']);
    $lokasiAsal = Lokasi::factory()->create(['nama_lokasi' => 'Ruang Lama']);
    $lokasiTujuan = Lokasi::factory()->create(['nama_lokasi' => 'Ruang Baru']);
    $barang = Barang::factory()->create([
        'kategori' => $kategori->nama_kategori,
        'lokasi' => $lokasiAsal->nama_lokasi,
    ]);
    $mutasi = Mutasi::factory()->create([
        'barang_id' => $barang->id,
        'lokasi_asal' => $lokasiAsal->nama_lokasi,
        'lokasi_tujuan' => $lokasiTujuan->nama_lokasi,
    ]);

    $this->actingAs($user)
        ->put(route('lokasi.update', $lokasiAsal), [
            'nama_lokasi' => 'Ruang Utama',
            'keterangan' => 'Renovasi',
        ])
        ->assertRedirect(route('lokasi.index'));

    expect($barang->fresh()->lokasi)->toBe('Ruang Utama');
    expect($mutasi->fresh()->lokasi_asal)->toBe('Ruang Utama');

    $this->actingAs($user)
        ->delete(route('lokasi.destroy', $lokasiAsal))
        ->assertRedirect(route('lokasi.index'))
        ->assertSessionHasErrors('lokasi');

    $this->assertModelExists($lokasiAsal);
});
