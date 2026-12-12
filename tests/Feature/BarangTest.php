<?php

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Peminjaman;
use App\Models\User;

test('authenticated user can list, filter, create, view, update, and delete barang', function (): void {
    $user = User::factory()->create();
    $kategori = Kategori::factory()->create(['nama_kategori' => 'Elektronik']);
    $lokasi = Lokasi::factory()->create(['nama_lokasi' => 'Laboratorium Komputer']);

    $this->actingAs($user)
        ->post(route('barang.store'), [
            'kode_barang' => 'BRG-100',
            'nama_barang' => 'Monitor LG 24 Inch',
            'kategori' => $kategori->nama_kategori,
            'lokasi' => $lokasi->nama_lokasi,
            'jumlah' => 8,
            'kondisi' => 'Baik',
            'keterangan' => 'Unit baru',
        ])
        ->assertRedirect(route('barang.index'));

    $barang = Barang::query()->where('kode_barang', 'BRG-100')->firstOrFail();

    $this->actingAs($user)
        ->get(route('barang.index', ['search' => 'Monitor', 'kondisi' => 'Baik']))
        ->assertOk()
        ->assertSee('Monitor LG 24 Inch');

    $this->actingAs($user)
        ->get(route('barang.show', $barang))
        ->assertOk()
        ->assertSee('BRG-100');

    $this->actingAs($user)
        ->put(route('barang.update', $barang), [
            'kode_barang' => 'BRG-100',
            'nama_barang' => 'Monitor LG 24 Inch IPS',
            'kategori' => $kategori->nama_kategori,
            'lokasi' => $lokasi->nama_lokasi,
            'jumlah' => 10,
            'kondisi' => 'Rusak Ringan',
            'keterangan' => 'Diperbarui',
        ])
        ->assertRedirect(route('barang.index'));

    expect($barang->fresh())
        ->nama_barang->toBe('Monitor LG 24 Inch IPS')
        ->jumlah->toBe(10)
        ->kondisi->toBe('Rusak Ringan');

    $this->actingAs($user)
        ->delete(route('barang.destroy', $barang))
        ->assertRedirect(route('barang.index'));

    $this->assertModelMissing($barang);
});

test('barang validation rejects invalid kondisi and non-existent master kategori or lokasi', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('barang.store'), [
            'kode_barang' => 'BRG-999',
            'nama_barang' => 'Router',
            'kategori' => 'Tidak Ada',
            'lokasi' => 'Tidak Ada',
            'jumlah' => 2,
            'kondisi' => 'Hilang',
        ])
        ->assertSessionHasErrors(['kategori', 'lokasi', 'kondisi']);
});

test('barang with active peminjaman cannot be deleted', function (): void {
    $user = User::factory()->create();
    $barang = Barang::factory()->create(['jumlah' => 5]);
    Peminjaman::factory()->create([
        'barang_id' => $barang->id,
        'status' => 'Dipinjam',
        'jumlah' => 1,
    ]);

    $this->actingAs($user)
        ->delete(route('barang.destroy', $barang))
        ->assertRedirect(route('barang.index'))
        ->assertSessionHasErrors('barang');

    $this->assertModelExists($barang);
});
