<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\profilcontroller;
use App\Http\Controllers\Dokumentasicontroller;
use App\Http\Controllers\aboutcontroller;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BlogController;

use App\Http\Controllers\Blog\tentangController;
use App\Http\Controllers\kontakBlogController;


Route::get('/', function () {
    return view('welcome'); // atau redirect/login, dsb
});


Route::get( '/profil', [profilcontroller::class,'show']);

Route::get('/Dokumentasi', [Dokumentasicontroller::class,'index']); //modul 3 Membuat Controller Pada Laravel

Route::get('/about/{nama}/{nim}/{umur}', [AboutController::class, 'show']);// modul 4 pasing data  mengunakan url

Route::get('/formulir', [UserController::class, 'create']); // modul 5 Request Data Pada Laravel
Route::post('/formulir', [UserController::class, 'store'])->name('formulir.store');

use App\Http\Controllers\BiodataController;// modul 4 Passing Data Controller Ke View Laravel
Route::get('/biodata', [BiodataController::class, 'index']); //Menggunakan Compac

// route blog modul 8
Route::get('/blog', [BlogController::class, 'home'])->name('home');
Route::get('/tentang', [BlogController::class, 'tentang'])->name('tentang');
Route::get('/kontak', [BlogController::class, 'kontak'])->name('kontak');
// Route CRUD
Route::get('/pegawai', [PegawaiController::class, 'index']);

// Route untuk menampilkan data pegawai
use App\Http\Controllers\PegawaiController;

// Route untuk menampilkan data pegawai
Route::get('/pegawai', [PegawaiController::class, 'index']);
Route::post('/pegawai/store', [PegawaiController::class, 'store']);
Route::get('/pegawai/tambah', [PegawaiController::class, 'tambah']);
Route::get('/pegawai/edit/{id}', [PegawaiController::class, 'edit']);
Route::post('/pegawai/update', [PegawaiController::class, 'update']);
Route::get('/pegawai/hapus/{id}', [PegawaiController::class, 'hapus']);

use App\Http\Controllers\MalasngodingController;
Route::get('/input', [MalasngodingController::class, 'input']);
Route::post('/proses', [MalasngodingController::class, 'proses']);

Route::get('/peha', function () {
    return view('errors.404');
});

use App\Http\Controllers\mahasiswaController;
// Route untuk menampilkan data mahasiswa
Route::get('/mahasiswa', [mahasiswaController::class, 'index']);
Route::post('/mahasiswa/store', [mahasiswaController::class, 'store']);
Route::get('/mahasiswa/tambah', [mahasiswaController::class, 'tambah']);
Route::get('/mahasiswa/edit/{id}', [mahasiswaController::class, 'edit']);
Route::post('/mahasiswa/update', [mahasiswaController::class, 'update']);
Route::get('/mahasiswa/hapus/{id}', [mahasiswaController::class, 'hapus']);

use App\Http\Controllers\KaryawanController;

Route::get('/karyawan', [KaryawanController::class, 'index']);
Route::post('/karyawan/store', [KaryawanController::class, 'store']);
Route::get('/karyawan/tambah', [KaryawanController::class, 'tambah']);
Route::get('/karyawan/edit/{id}', [KaryawanController::class, 'edit']);
Route::post('/karyawan/update', [KaryawanController::class, 'update']);
Route::get('/karyawan/hapus/{id}', [KaryawanController::class, 'hapus']);

use App\Http\Controllers\GuruController;

// Guru
Route::prefix('guru')->group(function () {
    Route::get('/', [GuruController::class, 'index'])->name('guru.index');
    Route::get('/tambah', [GuruController::class, 'tambah'])->name('guru.tambah');
    Route::post('/store', [GuruController::class, 'store'])->name('guru.store');
    Route::get('/edit/{id}', [GuruController::class, 'edit'])->name('guru.edit');
    Route::post('/update', [GuruController::class, 'update'])->name('guru.update');

    Route::get('/hapus/{id}', [GuruController::class, 'hapus'])->name('guru.hapus');
    Route::get('/trash', [GuruController::class, 'trash'])->name('guru.trash');
    Route::get('/kembalikan/{id}', [GuruController::class, 'kembalikan'])->name('guru.kembalikan');
    Route::get('/kembalikan_semua', [GuruController::class, 'kembalikan_semua'])->name('guru.kembalikan_semua');
    Route::get('/hapus_permanen/{id}', [GuruController::class, 'hapus_permanen'])->name('guru.hapus_permanen');
    Route::get('/hapus_permanen_semua', [GuruController::class, 'hapus_permanen_semua'])->name('guru.hapus_permanen_semua');
});

//pengguna
use App\Http\Controllers\PenggunaController;
Route::get('/pengguna', [PenggunaController::class, 'index']);

use App\Http\Controllers\WebController;
Route::get('/article', [WebController::class, 'index']);

use App\Http\Controllers\DikiController;
Route::get('/anggota', [DikiController::class, 'index']);

use App\Http\Controllers\ProfileController;

Route::get('/dashboard', function () {
return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

use App\Http\Controllers\DickyController;

Route::get('/enkripsi', [DickyController::class, 'enkripsi']);
Route::get('/data', [DickyController::class, 'data']);
Route::get('/data/{data_rahasia}', [DickyController::class, 'data_proses']);


use App\Http\Controllers\DikyController;
Route::get('/hash', [DikyController::class, 'hash']);

use App\Http\Controllers\UploadController;

Route::get('/upload', [UploadController::class, 'upload']);
Route::post('/upload/proses', [UploadController::class, 'proses_upload']);
Route::get('/upload/hapus/{id}', [UploadController::class, 'hapus']);
