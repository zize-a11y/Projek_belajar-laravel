<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Karyawan;

class KaryawanController extends Controller
{
    // Tampilkan semua data karyawan dengan pencarian
    public function index(Request $request)
    {
        $cari = $request->input('cari');

        $karyawan = Karyawan::when($cari, function ($query, $cari) {
            return $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', '%' . $cari . '%')
                  ->orWhere('alamat', 'like', '%' . $cari . '%');
            });
        })->paginate(10);

        $karyawan->appends(['cari' => $cari]);

        return view('karyawan.index', compact('karyawan'));
    }

    // Tampilkan form tambah karyawan
    public function tambah()
    {
        return view('karyawan.tambah');
    }

    // Simpan data karyawan baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
        ]);

        Karyawan::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
        ]);

        return redirect('/karyawan')->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    // Tampilkan form edit data karyawan
    public function edit($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        return view('karyawan.edit', compact('karyawan'));
    }

    // Update data karyawan
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
        ]);

        $karyawan = Karyawan::findOrFail($id);
        $karyawan->update([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
        ]);

        return redirect('/karyawan')->with('success', 'Data karyawan berhasil diupdate.');
    }

    // Hapus data karyawan
    public function hapus($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $karyawan->delete();

        return redirect('/karyawan')->with('success', 'Data karyawan berhasil dihapus.');
    }
}
