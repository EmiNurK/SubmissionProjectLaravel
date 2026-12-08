@extends('layouts.app')

@section('title', 'Inner Join')

@section('content')

<h2>Inner Join: Anggota dan Buku yang Dipinjam</h2>

<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Judul Buku</th>
        <th>Tanggal Pinjam</th>
    </tr>

    @foreach ($data as $row)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $row->nama }}</td>
            <td>{{ $row->judul }}</td>
            <td>{{ $row->tanggal_pinjam }}</td>
        </tr>
    @endforeach
</table>

@endsection