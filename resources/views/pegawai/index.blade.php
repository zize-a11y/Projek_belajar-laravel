<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pegawai</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <div class="card">
        <div class="card-body">

            <h2 class="text-center">
                <a href="https://www.malasngoding.com">www.malasngoding.com</a>
            </h2>

            <h3>Data Pegawai</h3>
            <p>Cari Data Pegawai :</p>

            <!-- Form Pencarian -->
            <form action="/pegawai" method="GET" class="form-inline mb-3">
                <input class="form-control" type="text" name="cari" placeholder="Cari Pegawai .." value="{{ request('cari') }}">
                <input class="btn btn-primary ml-3" type="submit" value="CARI">
            </form>

            <!-- Tabel Data -->
            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Umur</th>
                        <th>Alamat</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pegawai as $p)
                    <tr>
                        <td>{{ $p->pegawai_nama }}</td>
                        <td>{{ $p->pegawai_jabatan }}</td>
                        <td>{{ $p->pegawai_umur }}</td>
                        <td>{{ $p->pegawai_alamat }}</td>
                       <td>
                <div class="d-flex">
                <a href="/pegawai/edit/{{ $p->pegawai_id }}" class="btn btn-warning btn-sm mr-2">Edit</a>
                <a href="/pegawai/hapus/{{ $p->pegawai_id }}" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                </div>
                </td>


                    </tr>
                    @endforeach
                </tbody>
            </table>      

            <!-- Info Halaman -->
            <p>Halaman : {{ $pegawai->currentPage() }}</p>
            <p>Jumlah Data : {{ $pegawai->total() }}</p>
            <p>Data Per Halaman : {{ $pegawai->perPage() }}</p>

            <!-- Navigasi Halaman -->
            <div class="d-flex justify-content-center">
                {{ $pegawai->links('pagination::bootstrap-4') }}
            </div>

        </div>
    </div>
</div>

</body>
</html>