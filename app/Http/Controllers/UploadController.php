<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gambar;

class UploadController extends Controller
{
    public function upload()
    {
        $gambar = Gambar::all();
        return view('upload', compact('gambar'));
    }

    public function proses_upload(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'keterangan' => 'required',
        ]);

        $file = $request->file('file');
        $nama_file = time() . "_" . $file->getClientOriginalName();
        $tujuan_upload = 'data_file';

        $file->move(public_path($tujuan_upload), $nama_file);

        Gambar::create([
            'file' => $nama_file,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->back()->with('success', 'File berhasil diupload');
    }

    public function hapus($id)
    {
        $gambar = Gambar::findOrFail($id);

        $filePath = public_path('data_file/' . $gambar->file);
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        $gambar->delete();

        return redirect()->back()->with('success', 'File berhasil dihapus');
    }
}