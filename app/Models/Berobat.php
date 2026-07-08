<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Berobat extends Pivot
{
    protected $table = 'berobat';
    protected $fillable = [
        'no_transaksi',
        'pasien_id',
        'dokter_id',
        'tanggal_berobat',
        'keluhan',
        'biaya_admin',
    ];

    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'pasien_id');
    }

    public function dokter()
    {
        return $this->belongsTo(Dokter::class, 'dokter_id');
    }
}
