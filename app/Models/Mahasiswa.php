<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    // Pastikan kolom nim, nama, dan jurusan ada di array ini
    protected $fillable = ['nim', 'nama', 'jurusan', 'kelas_id', 'waktu_kuliah'];

    public function matakuliah()
{
    // Nama tabel pivot harus disebutkan jika tidak mengikuti standar alfabet
    return $this->belongsToMany(Matakuliah::class, 'mahasiswa_matakuliah');
}
// app/Models/Mahasiswa.php

public function kelas() {
    // Jika kolom di tabel mahasiswas adalah 'kelas_id'
    return $this->belongsTo(Kelas::class, 'kelas_id');
}
}