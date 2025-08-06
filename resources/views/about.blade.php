<!DOCTYPE html> 
<html>
<head>
    <title>Halaman About</title>
    <link rel="stylesheet" href="{{ asset('csstyles/about.css') }}">
</head>
<body>
    <div class="container">
        <img src="{{ asset('images/Bec_1.jpg') }}" alt="Foto Profil" class="profile-img">
        <h1>Nama: {{ $nama }}</h1>
        <h2>NIM: {{ $nim }}</h2>
        <h3>Umur: {{ $umur }} tahun</h3>
    </div>
</body>
</html>
