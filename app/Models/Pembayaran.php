<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [

        'pelanggan_id',

        'tahun',

        'bulan',

        'tanggal_bayar',

        'jumlah_bayar',

        'metode_bayar',

        'status',

        'keterangan'

    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }
}