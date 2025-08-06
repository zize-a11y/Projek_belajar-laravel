<!DOCTYPE html>
<html>
<head>
    <title>Data Guru (Trash)</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-GJzZqFGwb1QTTN6wy59ffF1BuGJpLSa9DkKMp0DgiMDm4iYMj70gZWKYbI706tWS"
          crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('csstyles/guru/trash.css') }}">
</head>
<body>

<div class="container mt-5">

    <div class="card">
        <div class="card-header text-center">
            <h4>Data Guru (Tong Sampah)</h4>
        </div>
        <div class="card-body">

            <a href="{{ route('guru.index') }}" class="btn btn-secondary btn-sm">Data Guru</a>
            <a href="{{ route('guru.trash') }}" class="btn btn-primary btn-sm">Tong Sampah</a>

            <hr>

            <a href="{{ url('/guru/kembalikan_semua') }}" class="btn btn-success btn-sm">Kembalikan Semua</a>
            <a href="{{ url('/guru/hapus_permanen_semua') }}" class="btn btn-danger btn-sm">Hapus Permanen Semua</a>

            <br><br>

            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>Nama</th>
                        <th>Umur</th>
                        <th width="30%">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($guru as $g)
                        <tr>
                            <td>{{ $g->nama }}</td>
                            <td>{{ $g->umur }}</td>
                            <td>
                                <a href="{{ url('/guru/kembalikan/' . $g->id) }}" class="btn btn-success btn-sm">Restore</a>
                                <a href="{{ url('/guru/hapus_permanen/' . $g->id) }}" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin hapus permanen?')">Hapus Permanen</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">Tidak ada data di tong sampah</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination --}}
            <div>
                {{ $guru->links() }}
            </div>

        </div>
    </div>
</div>

</body>
</html>
