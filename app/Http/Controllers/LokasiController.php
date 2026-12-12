<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Lokasi;
use App\Models\Mutasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LokasiController extends Controller
{
    public function index(Request $request): View
    {
        $query = Lokasi::query()->withCount('barangs');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $query->where(function ($q) use ($search): void {
                $q->where('nama_lokasi', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        $lokasis = $query->latest('id')->paginate(10)->withQueryString();

        return view('lokasi.index', compact('lokasis'));
    }

    public function create(): View
    {
        return view('lokasi.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lokasi' => ['required', 'string', 'max:255', Rule::unique('lokasis', 'nama_lokasi')],
            'keterangan' => ['nullable', 'string'],
        ]);

        Lokasi::query()->create($validated);

        return redirect()->route('lokasi.index')
            ->with('success', 'Lokasi berhasil ditambahkan!');
    }

    public function edit(Lokasi $lokasi): View
    {
        return view('lokasi.edit', compact('lokasi'));
    }

    public function update(Request $request, Lokasi $lokasi): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lokasi' => ['required', 'string', 'max:255', Rule::unique('lokasis', 'nama_lokasi')->ignore($lokasi->id)],
            'keterangan' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($lokasi, $validated): void {
            $oldName = $lokasi->nama_lokasi;

            $lokasi->update($validated);

            if ($oldName !== $validated['nama_lokasi']) {
                Barang::query()
                    ->where('lokasi', $oldName)
                    ->update(['lokasi' => $validated['nama_lokasi']]);

                Mutasi::query()
                    ->where('lokasi_asal', $oldName)
                    ->update(['lokasi_asal' => $validated['nama_lokasi']]);

                Mutasi::query()
                    ->where('lokasi_tujuan', $oldName)
                    ->update(['lokasi_tujuan' => $validated['nama_lokasi']]);
            }
        });

        return redirect()->route('lokasi.index')
            ->with('success', 'Lokasi berhasil diperbarui!');
    }

    public function destroy(Lokasi $lokasi): RedirectResponse
    {
        if ($lokasi->barangs()->exists()) {
            return redirect()->route('lokasi.index')
                ->withErrors(['lokasi' => 'Lokasi tidak dapat dihapus karena masih digunakan oleh data barang.']);
        }

        $lokasi->delete();

        return redirect()->route('lokasi.index')
            ->with('success', 'Lokasi berhasil dihapus!');
    }
}
