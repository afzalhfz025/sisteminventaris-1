<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(Request $request): View
    {
        $query = Kategori::query()->withCount('barangs');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $query->where(function ($q) use ($search): void {
                $q->where('nama_kategori', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        $kategoris = $query->latest('id')->paginate(10)->withQueryString();

        return view('kategori.index', compact('kategoris'));
    }

    public function create(): View
    {
        return view('kategori.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:255', Rule::unique('kategoris', 'nama_kategori')],
            'keterangan' => ['nullable', 'string'],
        ]);

        Kategori::query()->create($validated);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit(Kategori $kategori): View
    {
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:255', Rule::unique('kategoris', 'nama_kategori')->ignore($kategori->id)],
            'keterangan' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($kategori, $validated): void {
            $oldName = $kategori->nama_kategori;

            $kategori->update($validated);

            if ($oldName !== $validated['nama_kategori']) {
                Barang::query()
                    ->where('kategori', $oldName)
                    ->update(['kategori' => $validated['nama_kategori']]);
            }
        });

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        if ($kategori->barangs()->exists()) {
            return redirect()->route('kategori.index')
                ->withErrors(['kategori' => 'Kategori tidak dapat dihapus karena masih digunakan oleh data barang.']);
        }

        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}
