<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('csstyles/mahasiswa/tambah.css') }}">
    <title>Tambah Data Mahasiswa</title>
</head>

<body>
    <div class="container">
        <div class="card mt-5">
            <div class="card-header text-center">
                <strong>TAMBAH DATA MAHASISWA</strong>
            </div>
            <div class="card-body">
                <a href="/mahasiswa" class="btn btn-primary mb-3">Kembali</a>

                <form method="post" action="/mahasiswa/store">
                    @csrf

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" id="nama" name="nama" class="form-control"
                            placeholder="Nama mahsiswa ..">
                        @if ($errors->has('nama'))
                            <div class="text-danger mt-1">
                                {{ $errors->first('nama') }}
                            </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" name="nim" class="form-control" id="nim"
                            placeholder="NIM mahasiswa..." value="{{ old('nim') }}">
                        @if ($errors->has('nim'))
                            <div class="text-danger mt-1">
                                {{ $errors->first('nim') }}
                            </div>
                        @endif
                    </div>


                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea id="alamat" name="alamat" class="form-control" placeholder="Alamat mahasiswa .."></textarea>
                        @if ($errors->has('alamat'))
                            <div class="text-danger mt-1">
                                {{ $errors->first('alamat') }}
                            </div>
                        @endif
                    </div>

                    <div class="text-end">
                        <input type="submit" class="btn btn-success" value="Simpan">
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
