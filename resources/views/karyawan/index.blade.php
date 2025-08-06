<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Data Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('csstyles/karyawan/index.css') }}">
</head>

<body>

    <!-- Navbar Blur -->
    <nav class="navbar navbar-dark navbar-blur shadow-sm fixed-top">
        <div class="container">
            <span class="navbar-brand mx-auto title-center">Data Karyawan</span>
        </div>
    </nav>

    <div class="container" style="padding-top: 90px;">
        <div class="card mt-3">
            <div class="card-header text-center">
                <a href="https://www.malasngoding.com/category/laravel" target="_blank">www.malasngoding.com</a>
            </div>
            <div class="card-body table-container">
                <!-- Tombol tambah -->
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <a href="/karyawan/tambah" class="btn btn-primary">+ Input Karyawan Baru</a>

                    <!-- Form Pencarian -->
                    <form action="/karyawan" method="GET" class="d-flex" role="search">
                        <input type="text" name="cari" class="form-control me-2" placeholder="Cari karyawan..."
                            value="{{ request('cari') }}">
                        <button class="btn btn-outline-light" type="submit">Cari</button>
                    </form>
                </div>

                <!-- Tabel data -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-dark table-dark-custom align-middle">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Alamat</th>
                                <th style="width: 20%">OPSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($karyawan as $k)
                                <tr>
                                    <td>{{ $k->nama }}</td>
                                    <td>{{ $k->alamat }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="/karyawan/edit/{{ $k->id }}"
                                                class="btn custom-edit-button btn-sm me-2">Edit</a>
                                            <a href="/karyawan/hapus/{{ $k->id }}" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Info Halaman -->
                <p class="info-text">Halaman : {{ $karyawan->currentPage() }}</p>
                <p class="info-text">Jumlah Data : {{ $karyawan->total() }}</p>
                <p class="info-text">Data Per Halaman : {{ $karyawan->perPage() }}</p>


                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-3">
                    {{ $karyawan->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
