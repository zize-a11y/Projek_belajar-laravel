<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('csstyles/mahasiswa/index.css') }}">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-dark navbar-blur shadow-sm fixed-top">
        <div class="container">
            <span class="navbar-brand mx-auto title-center">Data Mahasiswa</span>
        </div>
    </nav>

    <div class="container" style="padding-top: 90px;">
        <div class="card mt-3">
            <div class="card-header text-center">
                <a href="https://www.malasngoding.com" target="_blank">www.malasngoding.com</a>
            </div>
            <div class="card-body table-container">
                <!-- Tombol tambah -->
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <a href="/mahasiswa/tambah" class="btn btn-primary mb-3">+ Tambah Mahasiswa</a>

                    <!-- Form Pencarian -->
                    <form action="/mahasiswa" method="GET" class="d-flex" role="search">
                        <input type="text" name="cari" class="form-control me-2" placeholder="Cari mahasiswa..."
                            value="{{ request('cari') }}">
                        <button class="btn btn-outline-light" type="submit">Cari</button>
                    </form>
                </div>

                <!-- Tabel Data -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-dark table-dark-custom align-middle">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>NIM</th>
                                <th>Alamat</th>
                                <th style="width: 20%">OPSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($mahasiswa as $m)
                                <tr>
                                    <td>{{ $m->nama }}</td>
                                    <td>{{ $m->nim }}</td>
                                    <td>{{ $m->alamat }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="/mahasiswa/edit/{{ $m->id }}"
                                                class="btn custom-edit-button">Edit</a>
                                            <a href="/mahasiswa/hapus/{{ $m->id }}" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <p class="info-text">Halaman : {{ $mahasiswa->currentPage() }}</p>
                <p class="info-text">Jumlah Data : {{ $mahasiswa->total() }}</p>
                <p class="info-text">Data Per Halaman : {{ $mahasiswa->perPage() }}</p>

                <!-- Navigasi Halaman -->
                <div class="d-flex justify-content-center mt-3">
                    {{ $mahasiswa->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
