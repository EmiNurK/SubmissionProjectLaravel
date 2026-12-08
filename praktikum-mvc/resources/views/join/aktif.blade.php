@extends('layouts.app')

@section('title', 'Anggota Aktif')

@section('content')

<h2>Anggota Aktif</h2>

<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
    </tr>

    @foreach ($data as $row)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $row->nama }}</td>
        </tr>
    @endforeach
</table>

@endsection