<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Pegawai</title>
    <link rel="stylesheet" href="{{ asset('csstyles/pegawai/tambah.css') }}">
</head>
<body>
    <div class="container">
        <h2><a href="https://www.malasngoding.com" target="_blank">www.malasngoding.com</a></h2>
        <h3>Data Pegawai</h3>
        <h3>Tambah Pegawai Baru</h3>
        
        <p><a href="{{ url('/pegawai') }}" style="text-decoration: none; color: #0056b3; ">&larr;  </a></p>

        <form action="{{ url('/pegawai/store') }}" method="POST">
            @csrf
            <label for="pegawai_nama">Nama:</label>
            <input type="text" name="pegawai_nama" required>

            <label for="pegawai_jabatan">Jabatan:</label>
            <input type="text" name="pegawai_jabatan" required>

            <label for="pegawai_umur">Umur:</label>
            <input type="number" name="pegawai_umur" required>

            <label for="pegawai_alamat">Alamat:</label>
            <textarea name="pegawai_alamat" required></textarea>

            <button type="submit">Simpan Data</button>
        </form>
    </div>
</body>
</html>
