{{-- Menghubungkan dengan view template master --}}
@extends('master')

{{-- Isi bagian judul halaman --}}
{{-- Cara penulisan isi section yang pendek --}}
@section('judul_halaman', 'Halaman Home')

{{-- Isi bagian konten --}}
{{-- Cara penulisan isi section yang panjang --}}
@section('konten')

<p>Ini Adalah Halaman Home</p>
<p>Selamat datang !</p>

@endsection
