<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumentasi
        
    </title>
    <link rel="stylesheet" href="{{ asset('csstyles/Dokumentasi.css') }}">
</head>
<body>
    <div class="container">
        <h1>DOKUMENTASI BELAJAR LARAVEL</h1>
        <div class="profile">
            <img src="{{ asset('images/mikasa.JPG') }}" alt="Foto Kiri">
            <div class="profile-text">
                <h2>Halo, saya sedang belajar Laravel!</h2>
                <p>Saya sedang memahami konsep <strong>Controller</strong> dan <em>Routing</em> di Laravel. Framework ini sangat membantu dalam membangun web secara terstruktur.</p>
            </div>
        </div>

        <p class="note">Catatan: Malas Ngoding</p>

        <ul>
            <li>Membuat route di <code>web.php</code></li>
            <li>Menghubungkan route ke controller</li>
            <li>Menampilkan view dari controller</li>
        </ul>
    </div>
</body>
</html>
