<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Poli extends Pivot
{
    protected $table = 'poli';
    protected $fillable = [
        'nama_poli',
    ];

    public function dokter()
    {
        return $this->hasMany(Dokter::class, 'poli_id');
    }
}
