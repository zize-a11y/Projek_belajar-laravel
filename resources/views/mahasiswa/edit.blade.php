<!DOCTYPE html>
<html>

<head>
    <title>Edit Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('csstyles/mahasiswa/edit.css') }}">
</head>

<body>
    <div class="container py-5">
        <div class="card">
            <div class="card-header text-center">
                <strong>EDIT DATA MAHASISWA</strong>
            </div>
            <div class="card-body">
                <a href="/mahasiswa" class="btn btn-primary mb-4">Kembali</a>

                <form method="POST" action="/mahasiswa/update">
                    @csrf
                    <input type="hidden" name="id" value="{{ $mahasiswa->id }}">

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" id="nama"
                            placeholder="Nama mahasiswa .." value="{{ $mahasiswa->nama }}">
                        @if ($errors->has('nama'))
                            <div class="text-danger mt-1">
                                {{ $errors->first('nama') }}
                            </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" name="nim" class="form-control" id="nim"
                            placeholder="NIM mahasiswa..." value="{{ old('nim', $mahasiswa->nim) }}">
                        @if ($errors->has('nim'))
                            <div class="text-danger mt-1">
                                {{ $errors->first('nim') }}
                            </div>
                        @endif
                    </div>


                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" id="alamat" rows="3" placeholder="Alamat mahasiswa ..">{{ $mahasiswa->alamat }}</textarea>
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
