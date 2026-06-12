<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artikel;
use App\Models\KategoriArtikel;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        $kategoriList = KategoriArtikel::withCount('artikel')->get();
        
        $query = Artikel::with(['penulis', 'kategori'])
                        ->orderBy('id', 'desc');

        if ($request->has('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        $artikel = $query->take(5)->get();

        return view('public.index', compact('artikel', 'kategoriList'));
    }

    public function show($id)
    {
        $artikel = Artikel::with(['penulis', 'kategori'])->findOrFail($id);
        $kategoriList = KategoriArtikel::withCount('artikel')->get();
        
        // 5 artikel terkait dari kategori yang sama, kecuali artikel yang sedang dilihat
        $artikelTerkait = Artikel::where('id_kategori', $artikel->id_kategori)
                                 ->where('id', '!=', $artikel->id)
                                 ->orderBy('id', 'desc')
                                 ->take(5)
                                 ->get();

        return view('public.show', compact('artikel', 'kategoriList', 'artikelTerkait'));
    }
}
