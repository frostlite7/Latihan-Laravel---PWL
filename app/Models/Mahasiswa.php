<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswas';

    protected $fillable = [
        'nim',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'jurusan_id',
        'angkatan',
        'jlh_sks',
    ];

    public function matakuliahs(): BelongsToMany {
        return $this->belongsToMany(Matakuliah::class, 'mahasiswa_matakuliahs', 'mhs_id', 'mk_id');
    }
    public function jurusan(): BelongsTo {
        return $this->belongsTo(Jurusan::class);
    }

}
