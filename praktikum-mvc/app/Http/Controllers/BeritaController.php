<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;

class BeritaController extends Controller
{
    // Menampilkan data berita
    public function index()
    {
        $berita = Berita::all();

        return view('berita.index', compact('berita'));
    }

    // Menampilkan form tambah berita
    public function create()
    {
        return view('berita.create');
    }

    // Menyimpan data berita
    public function store(Request $request)
    {
        $request->validate([
            'judul_berita' => 'required',
            'isi_berita' => 'required',
            'kategori_berita' => 'required',
        ]);

        Berita::create([
            'judul_berita' => $request->judul_berita,
            'isi_berita' => $request->isi_berita,
            'kategori_berita' => $request->kategori_berita,
        ]);

        return redirect('/berita')
            ->with('success', 'Data berhasil ditambahkan');
    }
}