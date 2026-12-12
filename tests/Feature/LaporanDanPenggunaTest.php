<?php

use App\Models\Barang;
use App\Models\User;

test('authenticated user can view laporan and export csv', function (): void {
    $user = User::factory()->create();
    Barang::factory()->create([
        'kode_barang' => 'BRG-CSV',
        'nama_barang' => 'Oscilloscope',
    ]);

    $this->actingAs($user)
        ->get(route('laporan.index'))
        ->assertOk()
        ->assertSee('Oscilloscope');

    $response = $this->actingAs($user)
        ->get(route('laporan.export-csv', ['jenis' => 'barang']));

    $response->assertOk();
    expect($response->headers->get('content-type'))->toContain('text/csv');
    expect($response->streamedContent())->toContain('Oscilloscope');
});

test('only admin can manage pengguna and cannot delete own account', function (): void {
    $admin = User::factory()->create(['role' => 'Admin']);
    $petugas = User::factory()->create(['role' => 'Petugas']);

    $this->actingAs($petugas)
        ->get(route('pengguna.index'))
        ->assertForbidden();

    $this->actingAs($admin)
        ->post(route('pengguna.store'), [
            'name' => 'Staf Baru',
            'email' => 'staf@inventaris.test',
            'role' => 'Petugas',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertRedirect(route('pengguna.index'));

    $this->assertDatabaseHas('users', [
        'email' => 'staf@inventaris.test',
        'role' => 'Petugas',
    ]);

    $this->actingAs($admin)
        ->delete(route('pengguna.destroy', $admin))
        ->assertRedirect(route('pengguna.index'))
        ->assertSessionHasErrors('user');

    $this->assertModelExists($admin);
});
