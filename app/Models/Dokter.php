<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Dokter extends Pivot
{
    protected $table = 'dokter';
    protected $fillable = [
        'nama',
        'poli_id'
    ];

    public function poli()
    {
        return $this->belongsTo(Poli::class, 'poli_id');
    }

    public function berobat()
    {
        return $this->hasMany(Berobat::class, 'dokter_id');
    }


}
