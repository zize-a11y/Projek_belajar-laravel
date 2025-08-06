{{-- Menghubungkan dengan view template master --}}
@extends('master')

{{-- Isi bagian judul halaman --}}
{{-- Cara penulisan isi section yang pendek --}}
@section('judul_halaman', 'Halaman Kontak')

{{-- Isi bagian konten --}}
{{-- Cara penulisan isi section yang panjang --}}
@section('konten')

<table border="1">
    <tr>
        <td>Email</td>
        <td>:</td>
        <td>azisaaurellia@gmail.com</td>
    </tr>
    <tr>
        <td>Hp</td>
        <td>:</td>
        <td>0823-4009-4115</td>
    </tr>
</table>

@endsection
