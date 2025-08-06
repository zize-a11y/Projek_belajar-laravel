<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MahasiswaController extends Controller
{
    // Menampilkan semua data mahasiswa dengan pencarian
    public function index(Request $request)
    {
        $cari = $request->input('cari');

        $mahasiswa = DB::table('mahasiswa')
            ->when($cari, function ($query, $cari) {
                return $query->where(function ($q) use ($cari) {
                    $q->where('nama', 'like', '%' . $cari . '%')
                      ->orWhere('nim', 'like', '%' . $cari . '%')
                      ->orWhere('alamat', 'like', '%' . $cari . '%');
                });
            })
            ->paginate(10);

        $mahasiswa->appends(['cari' => $cari]);

        return view('mahasiswa.index', ['mahasiswa' => $mahasiswa]);
    }

    // Menampilkan form tambah mahasiswa
    public function tambah()
    {
        return view('mahasiswa.tambah');
    }

    // Menyimpan data mahasiswa baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'   => 'required|max:255',
            'nim'    => 'required|integer',
            'alamat' => 'required|max:255',
        ]);

        DB::table('mahasiswa')->insert([
            'nama'      => $validated['nama'],
            'nim'       => $validated['nim'],
            'alamat'    => $validated['alamat'],
            'created_at'=> now(),
            'updated_at'=> now(),
        ]);

        return redirect('/mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    // Menampilkan form edit mahasiswa berdasarkan ID
    public function edit($id)
    {
        $mahasiswa = DB::table('mahasiswa')->where('id', $id)->first();

        return view('mahasiswa.edit', ['mahasiswa' => $mahasiswa]);
    }

    // Mengupdate data mahasiswa
    public function update(Request $request)
    {
        $validated = $request->validate([
            'id'     => 'required|integer',
            'nama'   => 'required|max:255',
            'nim'    => 'required|integer',
            'alamat' => 'required|max:255',
        ]);

        DB::table('mahasiswa')->where('id', $validated['id'])->update([
            'nama'      => $validated['nama'],
            'nim'       => $validated['nim'],
            'alamat'    => $validated['alamat'],
            'updated_at'=> now(),
        ]);

        return redirect('/mahasiswa')->with('success', 'Data mahasiswa berhasil diupdate.');
    }

    // Menghapus data mahasiswa berdasarkan ID
    public function hapus($id)
    {
        DB::table('mahasiswa')->where('id', $id)->delete();

        return redirect('/mahasiswa')->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
