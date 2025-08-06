<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GuruController extends Controller
{

    public function index(Request $request)
{
    $cari = $request->input('cari');

    $guru = DB::table('guru')
        ->whereNull('deleted_at')
        ->when($cari, function ($query, $cari) {
            return $query->where('nama', 'like', '%' . $cari . '%');
        })
        ->paginate(5);

    return view('guru.index', compact('guru', 'cari'));
}


    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'umur' => 'required|integer|min:18',
        ]);

        DB::table('guru')->insert([
            'nama' => $request->nama,
            'umur' => $request->umur,
            'created_at' => now(),
        ]);

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $guru = DB::table('guru')->where('id', $id)->first();
        return view('guru.edit', compact('guru'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'umur' => 'required|integer|min:18',
        ]);

        DB::table('guru')->where('id', $request->id)->update([
            'nama' => $request->nama,
            'umur' => $request->umur,
            'updated_at' => now(),
        ]);

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function hapus($id)
    {
        DB::table('guru')->where('id', $id)->update(['deleted_at' => now()]);
        return redirect()->route('guru.index')->with('success', 'Data guru berhasil dihapus sementara.');
    }

    public function trash()
    {
        $guru = DB::table('guru')->whereNotNull('deleted_at')->paginate(5);
        return view('guru.trash', compact('guru'));
    }

    public function kembalikan($id)
    {
        DB::table('guru')->where('id', $id)->update(['deleted_at' => null]);
        return redirect()->route('guru.trash')->with('success', 'Data guru berhasil dikembalikan.');
    }

    public function kembalikan_semua()
    {
        DB::table('guru')->whereNotNull('deleted_at')->update(['deleted_at' => null]);
        return redirect()->route('guru.trash')->with('success', 'Semua data berhasil dikembalikan.');
    }

    public function hapus_permanen($id)
    {
        DB::table('guru')->where('id', $id)->delete();
        return redirect()->route('guru.trash')->with('success', 'Data guru berhasil dihapus permanen.');
    }

    public function hapus_permanen_semua()
    {
        DB::table('guru')->whereNotNull('deleted_at')->delete();
        return redirect()->route('guru.trash')->with('success', 'Semua data dihapus permanen.');
    }
}
