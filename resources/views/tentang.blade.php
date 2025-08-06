{{-- Menghubungkan dengan view template master --}}
@extends('master')

{{-- Isi bagian judul halaman --}}
{{-- Cara penulisan isi section yang pendek --}}
@section('judul_halaman', 'Halaman Tentang')

{{-- Isi bagian konten --}}
{{-- Cara penulisan isi section yang panjang --}}
@section('konten')
<main class="container">
    <div class="card">
        <p>
           Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
           tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
           quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
           consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
           cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
           proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
        </p>
     </div>
</main>
@endsection
