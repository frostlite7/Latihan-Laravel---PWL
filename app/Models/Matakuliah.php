<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Matakuliah extends Model
{
    protected $table = 'matakuliahs';
    protected $fillable = [
        'kode_mk',
        'nama',
        'dosen_id',
        'sks',
        'semester'
    ];

    public function mahasiswas(): BelongsToMany {
        return $this->belongsToMany(Mahasiswa::class, 'mahasiswa_matakuliahs', 'mk_id', 'mahasiswa_id');
    }
}
