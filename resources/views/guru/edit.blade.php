<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Data Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('csstyles/guru/edit.css') }}">
</head>

<body>
    <div class="container py-5">
        <div class="card dark-card">
            <div class="card-header text-center dark-card-header">
                <strong>EDIT DATA GURU</strong>
            </div>
            <div class="card-body dark-card-body">
                <a href="/guru" class="btn btn-primary mb-4">Kembali</a>

                <form method="POST" action="/guru/update">
                    @csrf
                    <input type="hidden" name="id" value="{{ $guru->id }}">

                    <div class="mb-3">
                        <label for="nama" class="form-label text-light">Nama</label>
                        <input type="text" name="nama" class="form-control dark-input" id="nama"
                            placeholder="Nama guru .." value="{{ $guru->nama }}">
                        @if ($errors->has('nama'))
                            <div class="text-danger mt-1">
                                {{ $errors->first('nama') }}
                            </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="umur" class="form-label text-light">Umur</label>
                        <input type="number" name="umur" class="form-control dark-input" id="umur"
                            placeholder="Umur guru .." value="{{ $guru->umur }}">
                        @if ($errors->has('umur'))
                            <div class="text-danger mt-1">
                                {{ $errors->first('umur') }}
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
