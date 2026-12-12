<?php

use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\User;

test('creating peminjaman decrements stock and returning restores stock', function (): void {
    $user = User::factory()->create();
    $barang = Barang::factory()->create(['jumlah' => 10]);

    $this->actingAs($user)
        ->post(route('peminjaman.store'), [
            'barang_id' => $barang->id,
            'nama_peminjam' => 'Andi Wijaya',
            'jumlah' => 3,
            'tanggal_pinjam' => '2026-12-12',
            'keterangan' => 'Praktikum jaringan',
        ])
        ->assertRedirect(route('peminjaman.index'));

    expect($barang->fresh()->jumlah)->toBe(7);

    $peminjaman = Peminjaman::query()->firstOrFail();
    expect($peminjaman->status)->toBe('Dipinjam');

    $this->actingAs($user)
        ->patch(route('peminjaman.kembalikan', $peminjaman))
        ->assertRedirect(route('peminjaman.index'));

    expect($barang->fresh()->jumlah)->toBe(10);
    expect($peminjaman->fresh())
        ->status->toBe('Dikembalikan')
        ->tanggal_kembali->not->toBeNull();
});

test('peminjaman fails when jumlah exceeds available stock', function (): void {
    $user = User::factory()->create();
    $barang = Barang::factory()->create(['jumlah' => 2]);

    $this->actingAs($user)
        ->post(route('peminjaman.store'), [
            'barang_id' => $barang->id,
            'nama_peminjam' => 'Siti Aminah',
            'jumlah' => 5,
            'tanggal_pinjam' => '2026-12-12',
        ])
        ->assertSessionHasErrors('jumlah');

    expect($barang->fresh()->jumlah)->toBe(2);
    expect(Peminjaman::query()->count())->toBe(0);
});

test('deleting active peminjaman restores stock to barang', function (): void {
    $user = User::factory()->create();
    $barang = Barang::factory()->create(['jumlah' => 4]);
    $peminjaman = Peminjaman::factory()->create([
        'barang_id' => $barang->id,
        'jumlah' => 2,
        'status' => 'Dipinjam',
    ]);

    $this->actingAs($user)
        ->delete(route('peminjaman.destroy', $peminjaman))
        ->assertRedirect(route('peminjaman.index'));

    expect($barang->fresh()->jumlah)->toBe(6);
    $this->assertModelMissing($peminjaman);
});
