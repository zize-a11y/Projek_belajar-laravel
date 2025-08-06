<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('pegawai', function (Blueprint $table) {
        $table->id('pegawai_id'); // ID otomatis
        $table->string('pegawai_nama', 100); // Nama bisa panjang
        $table->string('pegawai_jabatan', 50); // Jabatan cukup fleksibel
        $table->integer('pegawai_umur'); // Umur sebagai integer
        $table->string('pegawai_alamat', 150); // Alamat pendek bisa pakai string
        $table->timestamps(); // created_at dan updated_at
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};
