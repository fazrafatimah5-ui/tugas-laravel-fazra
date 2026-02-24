<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matakuliah extends Model
{
    // Matakuliah.php
protected $fillable = ['kode_mk', 'nama_mk', 'sks'];

public function mahasiswa()
{
    return $this->belongsToMany(Mahasiswa::class, 'mahasiswa_matakuliah');
}
}
