<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengguna</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <div class="card">
        <div class="card-body">

            <h2 class="text-center">
                <a href="https://www.malasngoding.com">www.malasngoding.com</a>
            </h2>

            <h4 class="text-center my-3">Relasi One to One Eloquent - Data Pengguna dan Nomor Telepon</h4>

            <table class="table table-bordered table-striped mt-4">
                <thead class="thead-light">
                    <tr>
                        <th>Nama Pengguna</th>
                        <th>Nomor Telepon</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengguna as $p)
                    <tr>
                        <td>{{ $p->nama }}</td>
                        <td>{{ $p->telepon->nomor_telepon ?? 'Belum ada data' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>

</body>
</html>
