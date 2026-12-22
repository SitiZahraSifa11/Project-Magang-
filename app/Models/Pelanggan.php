<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pelanggan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode_pelanggan',
        'wilayah_id',
        'sektor',
        'nama',
        'alamat',
        'telepon',
        'paket_internet_id',
        'tahun',
        'bulan',
        'tanggal_daftar',
        'status',
        'keterangan',
    ];

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class);
    }

    public function paket()
    {
        return $this->belongsTo(PaketInternet::class, 'paket_internet_id');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class);
    }
    
}