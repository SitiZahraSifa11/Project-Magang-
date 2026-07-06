<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Wilayah extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_wilayah',
        'nama_wilayah',
        'keterangan'
    ];

    public function pelanggans()
    {
        return $this->hasMany(Pelanggan::class, 'wilayah_id');
    }
}