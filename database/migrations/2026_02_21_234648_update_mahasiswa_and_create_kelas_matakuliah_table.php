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
    // Tambah relasi ke tabel mahasiswa
    Schema::table('mahasiswas', function (Blueprint $table) {
        $table->foreignId('kelas_id')->nullable()->constrained('kelas')->onDelete('set null');
    });

    // Buat tabel pivot antara Kelas dan Mata Kuliah
    Schema::create('kelas_matakuliah', function (Blueprint $table) {
        $table->id();
        $table->foreignId('kelas_id')->constrained()->onDelete('cascade');
        $table->foreignId('matakuliah_id')->constrained()->onDelete('cascade');
        $table->string('hari');
        $table->time('jam_mulai');
        $table->timestamps();
    });
}
};
