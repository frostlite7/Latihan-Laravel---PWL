<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dosen extends Model
{
        protected $table = 'dosens';
    protected $fillable = [
        'nidn',
        'nama',
        'jurusan_id',
        'email',
        'no_hp'
    ];

    public function jurusan():BelongsTo {
        return $this->belongsTo(Jurusan::class);
    }
}
