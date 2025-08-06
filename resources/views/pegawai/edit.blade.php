<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Pegawai</title>
    <link rel="stylesheet" href="{{ asset('csstyles/pegawai/edit.css') }}">
</head>
<body>
    <div class="container">
        <h2><a href="https://www.malasngoding.com" target="_blank">www.malasngoding.com</a></h2>
        <h3>Data Pegawai</h3>
        <h3>Edit Pegawai</h3>

        <p>
            <a href="{{ url('/pegawai') }}" style="text-decoration: none; color: #0056b3;">&larr;</a>
        </p>

        <form action="{{ url('/pegawai/update') }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $pegawai->pegawai_id }}">

            <label for="pegawai_nama">Nama:</label>
            <input type="text" name="pegawai_nama" required value="{{ $pegawai->pegawai_nama }}">

            <label for="pegawai_jabatan">Jabatan:</label>
            <input type="text" name="pegawai_jabatan" required value="{{ $pegawai->pegawai_jabatan }}">

            <label for="pegawai_umur">Umur:</label>
            <input type="number" name="pegawai_umur" required value="{{ $pegawai->pegawai_umur }}">

            <label for="pegawai_alamat">Alamat:</label>
            <textarea name="pegawai_alamat" required>{{ $pegawai->pegawai_alamat }}</textarea>

            <button type="submit">Simpan Data</button>
        </form>
    </div>
</body>
</html>
