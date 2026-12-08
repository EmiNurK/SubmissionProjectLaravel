@extends('layouts.app')

@section('title', 'Left Join')

@section('content')

<h2>Left Join: Semua Anggota</h2>

<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Tanggal Pinjam</th>
    </tr>

    @foreach ($data as $row)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $row->nama }}</td>
            <td>
                {{ $row->tanggal_pinjam ?? 'Belum meminjam' }}
            </td>
        </tr>
    @endforeach
</table>

@endsection