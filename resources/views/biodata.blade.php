<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Biodata</title>
    <link rel="stylesheet" href="{{ asset('csstyles/biodata.css') }}">
</head>
<body>
    <div class="container">
        <img src="{{ asset('images/Bec_1.jpg') }}" alt="Foto Profil" class="profile-img">
        <h1>Biodata</h1>
        <p><strong>Nama:</strong> {{ $nama }}</p>
        <p><strong>Umur:</strong> {{ $umur }} tahun</p>
        <p><strong>Alamat:</strong> {{ $alamat }}</p>
    </div>
</body>
</html>
