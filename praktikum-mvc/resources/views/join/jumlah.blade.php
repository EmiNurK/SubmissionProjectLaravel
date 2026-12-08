@extends('layouts.app')

@section('title', 'Jumlah Peminjaman')

@section('content')

<h2>Jumlah Peminjaman Setiap Anggota</h2>

<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Jumlah Pinjam</th>
    </tr>

    @foreach ($data as $row)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $row->nama }}</td>
            <td>{{ $row->peminjaman_count }}</td>
        </tr>
    @endforeach
</table>

@endsection