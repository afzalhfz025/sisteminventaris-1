<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Mutasi;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $barangs = $this->filteredBarangs($request)->get();
        $mutasis = $this->filteredMutasis($request)->get();
        $peminjamans = $this->filteredPeminjamans($request)->get();

        $kategoris = Kategori::query()->orderBy('nama_kategori')->get();
        $lokasis = Lokasi::query()->orderBy('nama_lokasi')->get();

        $ringkasan = [
            'total_unit' => $barangs->sum('jumlah'),
            'total_jenis' => $barangs->count(),
            'total_mutasi' => $mutasis->count(),
            'peminjaman_aktif' => $peminjamans->where('status', 'Dipinjam')->count(),
        ];

        return view('laporan.index', compact(
            'barangs',
            'mutasis',
            'peminjamans',
            'kategoris',
            'lokasis',
            'ringkasan',
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $jenis = $request->string('jenis', 'barang')->toString();
        $filename = "laporan-{$jenis}-".now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($request, $jenis): void {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            if ($jenis === 'mutasi') {
                fputcsv($handle, ['No', 'Kode Barang', 'Nama Barang', 'Lokasi Asal', 'Lokasi Tujuan', 'Jumlah', 'Tanggal Mutasi', 'Keterangan']);
                foreach ($this->filteredMutasis($request)->get() as $index => $mutasi) {
                    fputcsv($handle, [
                        $index + 1,
                        $mutasi->barang->kode_barang ?? '-',
                        $mutasi->barang->nama_barang ?? '-',
                        $mutasi->lokasi_asal,
                        $mutasi->lokasi_tujuan,
                        $mutasi->jumlah,
                        $mutasi->tanggal_mutasi?->format('Y-m-d') ?? '-',
                        $mutasi->keterangan ?? '-',
                    ]);
                }
            } elseif ($jenis === 'peminjaman') {
                fputcsv($handle, ['No', 'Kode Barang', 'Nama Barang', 'Nama Peminjam', 'Jumlah', 'Tanggal Pinjam', 'Tanggal Kembali', 'Status', 'Keterangan']);
                foreach ($this->filteredPeminjamans($request)->get() as $index => $peminjaman) {
                    fputcsv($handle, [
                        $index + 1,
                        $peminjaman->barang->kode_barang ?? '-',
                        $peminjaman->barang->nama_barang ?? '-',
                        $peminjaman->nama_peminjam,
                        $peminjaman->jumlah,
                        $peminjaman->tanggal_pinjam?->format('Y-m-d') ?? '-',
                        $peminjaman->tanggal_kembali?->format('Y-m-d') ?? '-',
                        $peminjaman->status,
                        $peminjaman->keterangan ?? '-',
                    ]);
                }
            } else {
                fputcsv($handle, ['No', 'Kode Barang', 'Nama Barang', 'Kategori', 'Lokasi', 'Jumlah', 'Kondisi', 'Keterangan']);
                foreach ($this->filteredBarangs($request)->get() as $index => $barang) {
                    fputcsv($handle, [
                        $index + 1,
                        $barang->kode_barang,
                        $barang->nama_barang,
                        $barang->kategori,
                        $barang->lokasi,
                        $barang->jumlah,
                        $barang->kondisi,
                        $barang->keterangan ?? '-',
                    ]);
                }
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function filteredBarangs(Request $request)
    {
        $query = Barang::query();

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->string('kategori')->toString());
        }

        if ($request->filled('lokasi')) {
            $query->where('lokasi', $request->string('lokasi')->toString());
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->string('kondisi')->toString());
        }

        return $query->orderBy('nama_barang');
    }

    private function filteredMutasis(Request $request)
    {
        $query = Mutasi::query()->with('barang');

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_mutasi', '>=', $request->string('tanggal_dari')->toString());
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_mutasi', '<=', $request->string('tanggal_sampai')->toString());
        }

        return $query->latest('tanggal_mutasi')->latest('id');
    }

    private function filteredPeminjamans(Request $request)
    {
        $query = Peminjaman::query()->with('barang');

        if ($request->filled('status_peminjaman')) {
            $query->where('status', $request->string('status_peminjaman')->toString());
        }

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->string('tanggal_dari')->toString());
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_pinjam', '<=', $request->string('tanggal_sampai')->toString());
        }

        return $query->latest('tanggal_pinjam')->latest('id');
    }
}
