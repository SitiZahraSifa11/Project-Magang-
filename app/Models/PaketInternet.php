<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaketInternet extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode_paket',
        'nama_paket',
        'bandwidth',
        'harga',
        'deskripsi',
        'status'
    ];

    public function pelanggans()
    {
        return $this->hasMany(Pelanggan::class);
    }
}