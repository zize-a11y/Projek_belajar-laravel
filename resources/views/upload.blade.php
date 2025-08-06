<!DOCTYPE html>
<html>

<head>
    <title>Upload File Laravel 12</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>

<body>
    <div class="container py-5">

        <h2 class="text-center mb-4">Upload Gambar Laravel 12</h2>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $e)
                    <div>{{ $e }}</div>
                @endforeach
            </div>
        @endif

        <form action="/upload/proses" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>File Gambar</label>
                <input type="file" name="file" class="form-control">
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Upload</button>
        </form>

        <hr>
        <h4 class="mt-5">Data Gambar</h4>

        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>File</th>
                    <th>Keterangan</th>
                    <th>Opsi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($gambar as $g)
                    <tr>
                        <td><img src="{{ url('data_file/' . $g->file) }}" width="100px"></td>
                        <td>{{ $g->keterangan }}</td>
                        <td>
                            <a href="/upload/hapus/{{ $g->id }}" class="btn btn-danger btn-sm">Hapus</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</body>

</html>
