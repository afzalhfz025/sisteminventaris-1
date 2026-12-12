<?php

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

test('the application redirects guests to login and renders dashboard for authenticated users', function (): void {
    $this->get('/')->assertRedirect(route('login'));

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/')
        ->assertOk()
        ->assertSee('Dashboard');
});

test('database seeder populates initial master and transaction data idempotently', function (): void {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    expect(User::query()->where('email', 'admin@inventaris.test')->exists())->toBeTrue();
    expect(Kategori::query()->count())->toBe(3);
    expect(Lokasi::query()->count())->toBe(4);
    expect(Barang::query()->count())->toBe(4);
});
