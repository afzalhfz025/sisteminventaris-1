<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PeminjamanController extends Controller
{
    public function index(Request $request): View
    {
        $query = Peminjaman::query()->with('barang');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $query->where(function ($q) use ($search): void {
                $q->where('nama_peminjam', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%")
                    ->orWhereHas('barang', function ($barangQuery) use ($search): void {
                        $barangQuery->where('nama_barang', 'like', "%{$search}%")
                            ->orWhere('kode_barang', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $peminjamans = $query->latest('id')->paginate(10)->withQueryString();

        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create(): View
    {
        $barangs = Barang::query()
            ->where('jumlah', '>', 0)
            ->orderBy('nama_barang')
            ->get();

        return view('peminjaman.create', compact('barangs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'barang_id' => ['required', Rule::exists('barangs', 'id')],
            'nama_peminjam' => ['required', 'string', 'max:255'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_kembali' => ['nullable', 'date', 'after_or_equal:tanggal_pinjam'],
            'keterangan' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated): void {
            $jumlahPinjam = (int) $validated['jumlah'];

            $barang = Barang::query()
                ->whereKey($validated['barang_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($jumlahPinjam > $barang->jumlah) {
                throw ValidationException::withMessages([
                    'jumlah' => "Jumlah peminjaman melebihi stok tersedia ({$barang->jumlah}).",
                ]);
            }

            $barang->decrement('jumlah', $jumlahPinjam);

            Peminjaman::query()->create([
                'barang_id' => $barang->id,
                'nama_peminjam' => $validated['nama_peminjam'],
                'jumlah' => $jumlahPinjam,
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_kembali' => $validated['tanggal_kembali'] ?? null,
                'status' => 'Dipinjam',
                'keterangan' => $validated['keterangan'] ?? null,
            ]);
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman barang berhasil dicatat!');
    }

    public function edit(Peminjaman $peminjaman): View
    {
        $peminjaman->load('barang');

        return view('peminjaman.edit', compact('peminjaman'));
    }

    public function update(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        $validated = $request->validate([
            'nama_peminjam' => ['required', 'string', 'max:255'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_kembali' => ['nullable', 'date', 'after_or_equal:tanggal_pinjam'],
            'status' => ['required', Rule::in(['Dipinjam', 'Dikembalikan'])],
            'keterangan' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($peminjaman, $validated): void {
            $lockedLoan = Peminjaman::query()
                ->whereKey($peminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            $barang = Barang::query()
                ->whereKey($lockedLoan->barang_id)
                ->lockForUpdate()
                ->firstOrFail();

            $newJumlah = (int) $validated['jumlah'];
            $oldJumlah = (int) $lockedLoan->jumlah;
            $oldStatus = $lockedLoan->status;
            $newStatus = $validated['status'];

            if ($oldStatus === 'Dipinjam' && $newStatus === 'Dipinjam') {
                $selisih = $newJumlah - $oldJumlah;

                if ($selisih > $barang->jumlah) {
                    throw ValidationException::withMessages([
                        'jumlah' => "Penambahan jumlah peminjaman melebihi stok tersedia ({$barang->jumlah}).",
                    ]);
                }

                if ($selisih > 0) {
                    $barang->decrement('jumlah', $selisih);
                } elseif ($selisih < 0) {
                    $barang->increment('jumlah', abs($selisih));
                }
            } elseif ($oldStatus === 'Dipinjam' && $newStatus === 'Dikembalikan') {
                $barang->increment('jumlah', $oldJumlah);

                if (empty($validated['tanggal_kembali'])) {
                    $validated['tanggal_kembali'] = now()->toDateString();
                }
            } elseif ($oldStatus === 'Dikembalikan' && $newStatus === 'Dipinjam') {
                if ($newJumlah > $barang->jumlah) {
                    throw ValidationException::withMessages([
                        'jumlah' => "Jumlah peminjaman melebihi stok tersedia ({$barang->jumlah}).",
                    ]);
                }

                $barang->decrement('jumlah', $newJumlah);
                $validated['tanggal_kembali'] = null;
            }

            $lockedLoan->update([
                'nama_peminjam' => $validated['nama_peminjam'],
                'jumlah' => $newJumlah,
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_kembali' => $validated['tanggal_kembali'] ?? null,
                'status' => $newStatus,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil diperbarui!');
    }

    public function kembalikan(Peminjaman $peminjaman): RedirectResponse
    {
        DB::transaction(function () use ($peminjaman): void {
            $lockedLoan = Peminjaman::query()
                ->whereKey($peminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedLoan->status === 'Dikembalikan') {
                return;
            }

            $barang = Barang::query()
                ->whereKey($lockedLoan->barang_id)
                ->lockForUpdate()
                ->firstOrFail();

            $barang->increment('jumlah', $lockedLoan->jumlah);

            $lockedLoan->update([
                'status' => 'Dikembalikan',
                'tanggal_kembali' => now()->toDateString(),
            ]);
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Barang telah ditandai dikembalikan dan stok diperbarui!');
    }

    public function destroy(Peminjaman $peminjaman): RedirectResponse
    {
        DB::transaction(function () use ($peminjaman): void {
            $lockedLoan = Peminjaman::query()
                ->whereKey($peminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedLoan->status === 'Dipinjam') {
                $barang = Barang::query()
                    ->whereKey($lockedLoan->barang_id)
                    ->lockForUpdate()
                    ->first();

                if ($barang) {
                    $barang->increment('jumlah', $lockedLoan->jumlah);
                }
            }

            $lockedLoan->delete();
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus!');
    }
}
