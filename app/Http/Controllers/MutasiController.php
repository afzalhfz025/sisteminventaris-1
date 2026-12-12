<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Lokasi;
use App\Models\Mutasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MutasiController extends Controller
{
    public function index(Request $request): View
    {
        $query = Mutasi::query()->with('barang');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $query->where(function ($q) use ($search): void {
                $q->where('lokasi_asal', 'like', "%{$search}%")
                    ->orWhere('lokasi_tujuan', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%")
                    ->orWhereHas('barang', function ($barangQuery) use ($search): void {
                        $barangQuery->where('nama_barang', 'like', "%{$search}%")
                            ->orWhere('kode_barang', 'like', "%{$search}%");
                    });
            });
        }

        $mutasis = $query->latest('id')->paginate(10)->withQueryString();

        return view('mutasi.index', compact('mutasis'));
    }

    public function create(): View
    {
        $barangs = Barang::query()
            ->where('jumlah', '>', 0)
            ->orderBy('nama_barang')
            ->get();
        $lokasis = Lokasi::query()->orderBy('nama_lokasi')->get();

        return view('mutasi.create', compact('barangs', 'lokasis'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'barang_id' => ['required', Rule::exists('barangs', 'id')],
            'lokasi_asal' => ['required', 'string', Rule::exists('lokasis', 'nama_lokasi')],
            'lokasi_tujuan' => ['required', 'string', 'different:lokasi_asal', Rule::exists('lokasis', 'nama_lokasi')],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_mutasi' => ['required', 'date'],
            'keterangan' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated): void {
            $jumlahMutasi = (int) $validated['jumlah'];

            $barang = Barang::query()
                ->whereKey($validated['barang_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($validated['lokasi_asal'] !== $barang->lokasi) {
                throw ValidationException::withMessages([
                    'lokasi_asal' => "Lokasi asal harus sesuai dengan lokasi barang saat ini ({$barang->lokasi}).",
                ]);
            }

            if ($jumlahMutasi > $barang->jumlah) {
                throw ValidationException::withMessages([
                    'jumlah' => "Jumlah mutasi melebihi stok barang (tersedia: {$barang->jumlah}).",
                ]);
            }

            if ($jumlahMutasi === $barang->jumlah) {
                $barang->update([
                    'lokasi' => $validated['lokasi_tujuan'],
                ]);
            } else {
                $barang->decrement('jumlah', $jumlahMutasi);

                $barangTujuan = Barang::query()
                    ->where('nama_barang', $barang->nama_barang)
                    ->where('kategori', $barang->kategori)
                    ->where('lokasi', $validated['lokasi_tujuan'])
                    ->where('kondisi', $barang->kondisi)
                    ->lockForUpdate()
                    ->first();

                if ($barangTujuan) {
                    $barangTujuan->increment('jumlah', $jumlahMutasi);
                } else {
                    Barang::query()->create([
                        'kode_barang' => $this->generateMutasiKodeBarang($barang->kode_barang),
                        'nama_barang' => $barang->nama_barang,
                        'kategori' => $barang->kategori,
                        'lokasi' => $validated['lokasi_tujuan'],
                        'jumlah' => $jumlahMutasi,
                        'kondisi' => $barang->kondisi,
                        'keterangan' => $barang->keterangan,
                    ]);
                }
            }

            Mutasi::query()->create($validated);
        });

        return redirect()->route('mutasi.index')
            ->with('success', 'Mutasi barang berhasil dicatat!');
    }

    public function edit(Mutasi $mutasi): View
    {
        $mutasi->load('barang');

        return view('mutasi.edit', compact('mutasi'));
    }

    public function update(Request $request, Mutasi $mutasi): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_mutasi' => ['required', 'date'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $mutasi->update($validated);

        return redirect()->route('mutasi.index')
            ->with('success', 'Data mutasi berhasil diperbarui!');
    }

    public function destroy(Mutasi $mutasi): RedirectResponse
    {
        $mutasi->delete();

        return redirect()->route('mutasi.index')
            ->with('success', 'Data mutasi berhasil dihapus!');
    }

    private function generateMutasiKodeBarang(string $baseCode): string
    {
        $suffix = 1;

        do {
            $candidate = "{$baseCode}-M{$suffix}";
            $suffix++;
        } while (Barang::query()->where('kode_barang', $candidate)->exists());

        return $candidate;
    }
}
