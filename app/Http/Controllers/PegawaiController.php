<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View; 

class PegawaiController extends Controller
{
    // Menampilkan semua data pegawai dengan pencarian
    public function index(Request $request)
    {
        // Ambil query pencarian jika ada
        $cari = $request->input('cari');

        // Ambil data pegawai, filter jika ada pencarian
        $pegawai = DB::table('pegawai')
        ->when($cari, function ($query, $cari) {
        return $query->where(function ($q) use ($cari) {
        $q->where('pegawai_nama', 'like', '%' . $cari . '%')
          ->orWhere('pegawai_jabatan', 'like', '%' . $cari . '%')
          ->orWhere('pegawai_alamat', 'like', '%' . $cari . '%')
          ->orWhere('pegawai_umur', 'like', '%' . $cari . '%');
    });
})

            ->paginate(10); // menampilkan 10 data per halaman

        // Menyimpan nilai pencarian agar tetap tampil di input
        $pegawai->appends(['cari' => $cari]);

        return view('pegawai.index', ['pegawai' => $pegawai]);
    }

    // Menampilkan form tambah pegawai
    public function tambah()
    {
        return view('pegawai.tambah');
    }

    // Menyimpan data pegawai baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pegawai_nama'    => 'required|max:255',
            'pegawai_jabatan' => 'required|max:255',
            'pegawai_umur'    => 'required|integer',
            'pegawai_alamat'  => 'required|max:255',
        ]);

        DB::table('pegawai')->insert([
            'pegawai_nama'    => $validated['pegawai_nama'],
            'pegawai_jabatan' => $validated['pegawai_jabatan'],
            'pegawai_umur'    => $validated['pegawai_umur'],
            'pegawai_alamat'  => $validated['pegawai_alamat'],
        ]);

        return redirect('/pegawai')->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    // Menampilkan form edit data pegawai berdasarkan id
    public function edit($id)
    {
        $pegawai = DB::table('pegawai')->where('pegawai_id', $id)->first();     
        
        return view('pegawai.edit', ['pegawai' => $pegawai]);
    }

    // Mengupdate data pegawai
    public function update(Request $request)
    {
        $validated = $request->validate([
            'id'              => 'required|integer',
            'pegawai_nama'    => 'required|max:255', 
            'pegawai_jabatan' => 'required|max:255',
            'pegawai_umur'    => 'required|integer',
            'pegawai_alamat'  => 'required|max:255',
        ]);

        DB::table('pegawai')->where('pegawai_id', $validated['id'])->update([
            'pegawai_nama'    => $validated['pegawai_nama'],
            'pegawai_jabatan' => $validated['pegawai_jabatan'],
            'pegawai_umur'    => $validated['pegawai_umur'],
            'pegawai_alamat'  => $validated['pegawai_alamat'],
        ]);

        return redirect('/pegawai')->with('success', 'Data pegawai berhasil diupdate.');
    }

    // Menghapus data pegawai berdasarkan ID
    public function hapus($id)
    {
        DB::table('pegawai')->where('pegawai_id', $id)->delete();
        return redirect('/pegawai')->with('success', 'Data pegawai berhasil dihapus.');
    }
}
