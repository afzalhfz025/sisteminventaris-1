<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('guests are redirected to login page from protected routes', function (): void {
    $this->get(route('barang.index'))->assertRedirect(route('login'));
    $this->get(route('peminjaman.index'))->assertRedirect(route('login'));
    $this->get(route('laporan.index'))->assertRedirect(route('login'));
});

test('user can sign in with valid credentials and sign out', function (): void {
    $user = User::factory()->create([
        'email' => 'admin@inventaris.test',
        'password' => Hash::make('secret123'),
    ]);

    $this->get(route('login'))->assertOk()->assertSee('INVENTARIS LAB');

    $this->post(route('login.attempt'), [
        'email' => 'admin@inventaris.test',
        'password' => 'secret123',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);

    $this->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});

test('user cannot sign in with invalid password', function (): void {
    User::factory()->create([
        'email' => 'admin@inventaris.test',
        'password' => Hash::make('secret123'),
    ]);

    $this->post(route('login.attempt'), [
        'email' => 'admin@inventaris.test',
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});
