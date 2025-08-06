<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class DickyController extends Controller
{
    public function enkripsi()
    {
        $encrypted = Crypt::encryptString('Belajar Laravel Di malasngoding.com');
        $decrypted = Crypt::decryptString($encrypted);

        echo "Hasil Enkripsi : " . $encrypted;
        echo "<br/>";
        echo "<br/>";
        echo "Hasil Dekripsi : " . $decrypted;
    }

    public function data()
    {
        $parameter = [
            'nama' => 'Zize',
            'pekerjaan' => 'Programmer',
        ];

        $enkripsi = Crypt::encrypt($parameter);

        echo "<a href='/data/" . urlencode($enkripsi) . "'>Klik</a>";
    }

    public function data_proses($data_rahasia)
    {
        $data = Crypt::decrypt($data_rahasia);

        echo "Nama : " . $data['nama'];
        echo "<br/>";
        echo "Pekerjaan : " . $data['pekerjaan'];
    }
}
