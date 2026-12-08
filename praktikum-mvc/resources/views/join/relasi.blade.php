@extends('layouts.app')

@section('title', 'Relasi Eloquent')

@section('content')

<h2>Relasi Eloquent: Anggota dan Buku</h2>

<table>
    <tr>
        <th>No</th>
        <th>Anggota</th>
        <th>Buku</th>
        <th>Tanggal Pinjam</th>
    </tr>

    @foreach ($data as $row)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $row->anggota->nama }}</td>
            <td>{{ $row->buku->judul }}</td>
            <td>{{ $row->tanggal_pinjam }}</td>
        </tr>
    @endforeach
</table>

@endsection