<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Mutasi;
use App\Models\Peminjaman;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $totalBarang = (int) Barang::query()->sum('jumlah');
        $jumlahJenis = Barang::query()->count();
        $barangBaik = Barang::query()->where('kondisi', 'Baik')->count();
        $barangRusak = Barang::query()->whereIn('kondisi', [
            'Rusak Ringan',
            'Rusak Berat',
        ])->count();

        $peminjamanAktif = Peminjaman::query()
            ->where('status', 'Dipinjam')
            ->count();
        $totalMutasi = Mutasi::query()->count();

        $barangTerbaru = Barang::query()
            ->latest('id')
            ->take(5)
            ->get();

        $peminjamanTerbaru = Peminjaman::query()
            ->with('barang')
            ->where('status', 'Dipinjam')
            ->latest('id')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalBarang',
            'jumlahJenis',
            'barangBaik',
            'barangRusak',
            'peminjamanAktif',
            'totalMutasi',
            'barangTerbaru',
            'peminjamanTerbaru',
        ));
    }
}
