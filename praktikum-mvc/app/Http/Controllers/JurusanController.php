<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index()
    {
        $jurusans = Jurusan::orderBy('nama')->get();

        return view('jurusan.index', compact('jurusans'));
    }

    public function show($id)
    {
        $jurusan = Jurusan::findOrFail($id);

        return view('jurusan.show', compact('jurusan'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:5|unique:jurusans,kode',
            'nama' => 'required|string|max:100',
        ]);

        Jurusan::create($validated);

        return redirect()
            ->route('jurusan.index')
            ->with('success', 'Data jurusan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $jurusan = Jurusan::findOrFail($id);

        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, $id)
{
    $jurusan = Jurusan::findOrFail($id);

    $validated = $request->validate([
        'kode' => 'required|string|max:5|unique:jurusans,kode,' . $id,
        'nama' => 'required|string|max:100',
        'jenjang' => 'nullable|in:S1,S2,S3',
        'akreditasi' => 'nullable|string|max:10',
        'keterangan' => 'nullable|string',
    ]);

    $jurusan->update($validated);

    return redirect()
        ->route('jurusan.index')
        ->with('success', 'Data jurusan berhasil diubah.');
}
}