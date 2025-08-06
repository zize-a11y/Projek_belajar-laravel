<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Data Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('csstyles/karyawan/edit.css') }}">
</head>

<body>
    <div class="container py-5">
        <div class="card">
            <div class="card-header text-center">
                <strong>EDIT DATA KARYAWAN</strong>
            </div>
            <div class="card-body">
                <a href="/karyawan" class="btn btn-primary mb-4">Kembali</a>

                <form method="POST" action="/karyawan/update">
                    @csrf
                    <input type="hidden" name="id" value="{{ $karyawan->id }}">

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" id="nama" placeholder="Nama karyawan .."
                            value="{{ $karyawan->nama }}">
                        @if ($errors->has('nama'))
                            <div class="text-danger mt-1">
                                {{ $errors->first('nama') }}
                            </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" id="alamat" rows="3" placeholder="Alamat karyawan ..">{{ $karyawan->alamat }}</textarea>
                        @if ($errors->has('alamat'))
                            <div class="text-danger mt-1">
                                {{ $errors->first('alamat') }}
                            </div>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-success">Simpan</button>
                </form>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
