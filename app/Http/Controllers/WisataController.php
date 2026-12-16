<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WisataController extends Controller
{
    public function dashboard()
    {
        $totalWisata = Wisata::count();
        $totalKategori = Wisata::distinct('kategori')->count('kategori');
        $wisataTerbaru = Wisata::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalWisata',
            'totalKategori',
            'wisataTerbaru'
        ));
    }

    public function index(Request $request)
    {
        $query = Wisata::query();

        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($builder) use ($keyword) {
                $builder->where('nama_wisata', 'like', "%{$keyword}%")
                    ->orWhere('lokasi', 'like', "%{$keyword}%")
                    ->orWhere('kategori', 'like', "%{$keyword}%");
            });
        }

        $wisatas = $query->latest()->get();

        return view('admin.wisata.index', compact('wisatas'));
    }

    public function create()
    {
        return view('admin.wisata.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_wisata' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'harga_tiket' => 'required|numeric|min:0',
            'jam_operasional' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
        ]);

        $validated['gambar'] = $request->file('gambar')
            ->store('wisata', 'public');

        Wisata::create($validated);

        return redirect()->route('admin.wisata.index')
            ->with('success', 'Data wisata berhasil ditambahkan.');
    }

    public function edit(Wisata $wisata)
    {
        return view('admin.wisata.edit', compact('wisata'));
    }

    public function update(Request $request, Wisata $wisata)
    {
        $validated = $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_wisata' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'harga_tiket' => 'required|numeric|min:0',
            'jam_operasional' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
        ]);

        if ($request->hasFile('gambar')) {
            if ($wisata->gambar) {
                Storage::disk('public')->delete($wisata->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('wisata', 'public');
        }

        $wisata->update($validated);

        return redirect()->route('admin.wisata.index')
            ->with('success', 'Data wisata berhasil diperbarui.');
    }

    public function destroy(Wisata $wisata)
    {
        if ($wisata->gambar) {
            Storage::disk('public')->delete($wisata->gambar);
        }

        $wisata->delete();

        return redirect()->route('admin.wisata.index')
            ->with('success', 'Data wisata berhasil dihapus.');
    }
}
