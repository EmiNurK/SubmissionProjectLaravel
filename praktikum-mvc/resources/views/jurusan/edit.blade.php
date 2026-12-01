<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Ubah Jurusan</title>
</head>

<body>
    <h1>Ubah Data Jurusan</h1>

    <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label>Kode Jurusan</label>
        <input
            type="text"
            name="kode"
            value="{{ old('kode', $jurusan->kode) }}"
        >
    </div>

    <br>

    <div>
        <label>Nama Jurusan</label>
        <input
            type="text"
            name="nama"
            value="{{ old('nama', $jurusan->nama) }}"
        >
    </div>

    <br>

    <div>
        <label>Jenjang</label>
        <select name="jenjang">
            <option value="">Pilih Jenjang</option>
            @foreach (['S1', 'S2', 'S3'] as $jenjang)
                <option value="{{ $jenjang }}"
                    {{ old('jenjang', $jurusan->jenjang) == $jenjang ? 'selected' : '' }}>
                    {{ $jenjang }}
                </option>
            @endforeach
        </select>
    </div>

    <br>

    <div>
        <label>Akreditasi</label>
        <select name="akreditasi">
            <option value="">Pilih Akreditasi</option>
            @foreach (['Unggul', 'A', 'B', 'C'] as $akreditasi)
                <option value="{{ $akreditasi }}"
                    {{ old('akreditasi', $jurusan->akreditasi) == $akreditasi ? 'selected' : '' }}>
                    {{ $akreditasi }}
                </option>
            @endforeach
        </select>
    </div>

    <br>

    <div>
        <label>Keterangan</label>
        <textarea name="keterangan" rows="4">{{ old('keterangan', $jurusan->keterangan) }}</textarea>
    </div>

    <br>

    <button type="submit">Simpan Perubahan</button>

    <a href="{{ route('jurusan.index') }}">Batal</a>
</form>
</body>

</html>