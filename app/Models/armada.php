<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class armada extends Model
{
    use HasFactory;
    protected $table = 'armada';
    protected $fillable = [
        'nomor_armada',
        'jenis_kendaraan',
        'status',
        'kapasitas_muatan',
    ];

    public function pengirimans()
    {
        return $this->hasMany(pengiriman::class, 'armada_id');
    }

    public function pemesanans()
    {
        return $this->hasMany(pemesanan::class, 'armada_id');
    }

    public function checkins()
    {
        return $this->hasMany(lokasi_checkin::class, 'armada_id');
    }

}
