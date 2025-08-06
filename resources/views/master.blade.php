<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tutorial Laravel 12 : Sistem Template Blade Laravel</title>
    <link rel="stylesheet" href="{{ asset('csstyles/Blog.css') }}">
</head>
<body>

    <header>
        <h2>Blog MalasNgoding</h2>
        <nav>
        <a href="{{ route('tentang') }}">Tentang</a>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('kontak') }}">Kontak</a>
        </nav>

    </header>

    <hr/>
    <br/><br/>
    
    <!-- bagian judul halaman blog -->
    <h3> @yield('judul_halaman') </h3>

    <body>
    <div class="container">
        @yield('konten')
    </div>
</body>


    <br/><br/>
    <hr/>

    <footer>
        <p>&copy; <a href="https://www.malasngoding.com">www.malasngoding.com</a>. 2018 – 2025</p>
    </footer>

</body>
</html>
