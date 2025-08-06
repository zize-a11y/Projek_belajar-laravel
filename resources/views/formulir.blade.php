<!DOCTYPE html>
<html>
<head>
    <title>Formulir Data</title>
</head>
<body>
    <h2>Formulir Pengisian Data</h2>
    <link rel="stylesheet" href="{{ asset('csstyles/formulir.css') }}">

    <form action="{{ route('formulir.store') }}" method="POST">
        @csrf
        <label for="nama">Nama:</label>
        <input type="text" name="nama" id="nama" required><br><br>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required><br><br>

        <button type="submit">Kirim</button>
    </form>
</body>
</html>
