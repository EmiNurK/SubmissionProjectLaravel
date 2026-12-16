<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    // 1. Inner Join
    public function inner()
    {
        $data = Peminjaman::join('anggota', 'anggota.id', '=', 'peminjaman.anggota_id')
            ->join('buku', 'buku.id', '=', 'peminjaman.buku_id')
            ->select('anggota.nama', 'buku.judul', 'peminjaman.tanggal_pinjam')
            ->get();

        return view('join.inner', compact('data'));
    }

    // 2. Left Join
    public function left()
    {
        $data = Anggota::leftJoin('peminjaman', 'anggota.id', '=', 'peminjaman.anggota_id')
            ->select('anggota.nama', 'peminjaman.tanggal_pinjam')
            ->get();

        return view('join.left', compact('data'));
    }

    // 3. Relasi Eloquent
    public function relasi()
    {
        $data = Peminjaman::with(['anggota', 'buku'])->get();

        return view('join.relasi', compact('data'));
    }

    // 4. Anggota Aktif
    public function aktif()
    {
        $data = Anggota::has('peminjaman')->get();

        return view('join.aktif', compact('data'));
    }

    // 5. Jumlah Peminjaman
    public function jumlah()
    {
        $data = Anggota::withCount('peminjaman')->get();

        return view('join.jumlah', compact('data'));
    }

    // 6. Inner Join JSON
    public function innerJson()
    {
        $data = Peminjaman::join('anggota', 'anggota.id', '=', 'peminjaman.anggota_id')
            ->join('buku', 'buku.id', '=', 'peminjaman.buku_id')
            ->select('anggota.nama', 'buku.judul', 'peminjaman.tanggal_pinjam')
            ->get();

        return response()->json($data);
    }

    // 7. Left Join JSON
    public function leftJson()
    {
        $data = Anggota::leftJoin('peminjaman', 'anggota.id', '=', 'peminjaman.anggota_id')
            ->select('anggota.nama', 'peminjaman.tanggal_pinjam')
            ->get();

        return response()->json($data);
    }

    // 8. Right Join JSON
    public function rightJson()
    {
        $data = DB::table('peminjaman')
            ->rightJoin('buku', 'buku.id', '=', 'peminjaman.buku_id')
            ->leftJoin('anggota', 'anggota.id', '=', 'peminjaman.anggota_id')
            ->select('anggota.nama', 'buku.judul', 'peminjaman.tanggal_pinjam')
            ->get();

        return response()->json($data);
    }

    // 9. Anggota Aktif JSON
    public function aktifJson()
    {
        $data = Anggota::has('peminjaman')->get();

        return response()->json($data);
    }

    // 10. Jumlah Peminjaman JSON
    public function jumlahJson()
    {
        $data = Anggota::withCount('peminjaman')->get();

        return response()->json($data);
    }
}
