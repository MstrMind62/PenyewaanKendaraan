<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Armada extends Model
{
    protected $table = 'Rental_kendaraan_armada';

    protected $primaryKey = 'id_armada';

    public $timestamps = false;

    protected $fillable = [
    'nama_kendaraan',
    'tipe',
    'harga_sewa',
    'transmisi',
    'warna',
    'estimasi_kapasitas',
    'tahun_kendaraan',
    'catatan',
    'stok',
    'plat_nomor',
    'status_ketersediaan',
    'gambar',
    ];

    public function getRouteKeyName()
    {
        return $this->primaryKey;
    }

    public function pemesanans()
    {
        return $this->hasMany(
            Pemesanan::class,
            'id_armada',
            'id_armada'
        );
    }
}
