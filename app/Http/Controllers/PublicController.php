<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    // Menampilkan halaman utama
    public function index(Request $request)
    {
        $query = Wisata::query();

        // Fitur pencarian
        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($builder) use ($keyword) {
                $builder->where('nama_wisata', 'like', "%{$keyword}%")
                    ->orWhere('lokasi', 'like', "%{$keyword}%")
                    ->orWhere('kategori', 'like', "%{$keyword}%");
            });
        }

        // Menampilkan data wisata
        $wisatas = $query->latest()->paginate(9)->withQueryString();

        return view('public.home', compact('wisatas'));
    }

    // Menampilkan detail wisata
    public function show(Wisata $wisata)
    {
        return view('public.detail', compact('wisata'));
    }
}
