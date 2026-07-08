<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Pasien extends Pivot
{
    protected $table = 'pasien';
    protected $fillable = [
        'nama',
        'alamat',
        'usia',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
    ];

    public function berobat()
    {
        return $this->hasMany(Berobat::class, 'pasien_id');
    }
}
