<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(Request $request): View
    {
        $query = Barang::query();

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $query->where(function ($q) use ($search): void {
                $q->where('kode_barang', 'like', "%{$search}%")
                    ->orWhere('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->string('kondisi')->toString());
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->string('kategori')->toString());
        }

        if ($request->filled('lokasi')) {
            $query->where('lokasi', $request->string('lokasi')->toString());
        }

        $barangs = $query->latest('id')->paginate(10)->withQueryString();
        $kategoris = Kategori::query()->orderBy('nama_kategori')->get();
        $lokasis = Lokasi::query()->orderBy('nama_lokasi')->get();

        return view('barang.index', compact('barangs', 'kategoris', 'lokasis'));
    }

    public function create(): View
    {
        $kategoris = Kategori::query()->orderBy('nama_kategori')->get();
        $lokasis = Lokasi::query()->orderBy('nama_lokasi')->get();

        return view('barang.create', compact('kategoris', 'lokasis'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_barang' => ['required', 'string', 'max:50', Rule::unique('barangs', 'kode_barang')],
            'nama_barang' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', Rule::exists('kategoris', 'nama_kategori')],
            'lokasi' => ['required', 'string', Rule::exists('lokasis', 'nama_lokasi')],
            'jumlah' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', Rule::in(['Baik', 'Rusak Ringan', 'Rusak Berat'])],
            'keterangan' => ['nullable', 'string'],
        ]);

        Barang::query()->create($validated);

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan!');
    }

    public function show(Barang $barang): View
    {
        $barang->load([
            'mutasis' => fn ($query) => $query->latest('tanggal_mutasi')->latest('id'),
            'peminjamans' => fn ($query) => $query->latest('tanggal_pinjam')->latest('id'),
        ]);

        return view('barang.show', compact('barang'));
    }

    public function edit(Barang $barang): View
    {
        $kategoris = Kategori::query()->orderBy('nama_kategori')->get();
        $lokasis = Lokasi::query()->orderBy('nama_lokasi')->get();

        return view('barang.edit', compact('barang', 'kategoris', 'lokasis'));
    }

    public function update(Request $request, Barang $barang): RedirectResponse
    {
        $validated = $request->validate([
            'kode_barang' => ['required', 'string', 'max:50', Rule::unique('barangs', 'kode_barang')->ignore($barang->id)],
            'nama_barang' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', Rule::exists('kategoris', 'nama_kategori')],
            'lokasi' => ['required', 'string', Rule::exists('lokasis', 'nama_lokasi')],
            'jumlah' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', Rule::in(['Baik', 'Rusak Ringan', 'Rusak Berat'])],
            'keterangan' => ['nullable', 'string'],
        ]);

        $barang->update($validated);

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil diperbarui!');
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        $hasActiveLoan = $barang->peminjamans()
            ->where('status', 'Dipinjam')
            ->exists();

        if ($hasActiveLoan) {
            return redirect()->route('barang.index')
                ->withErrors(['barang' => 'Barang tidak dapat dihapus karena masih memiliki peminjaman aktif.']);
        }

        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil dihapus!');
    }
}
