<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    public function mahasiswa() {
    return $this->hasMany(Mahasiswa::class);
}

public function matakuliah() {
    return $this->belongsToMany(Matakuliah::class, 'kelas_matakuliah')
                ->withPivot('hari', 'jam_mulai');
}
}
