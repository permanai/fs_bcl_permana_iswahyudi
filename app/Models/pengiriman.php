<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pengiriman extends Model
{
    use HasFactory;
    protected $table = 'pengiriman';
    protected $fillable = [
        'nomor_pengiriman',
        'tanggal_pengiriman',
        'lokasi_asal',
        'lokasi_tujuan',
        'status',
        'detail_barang',
        'armada_id',
        'driver_id',
    ];

    public function armada()
    {
        return $this->belongsTo(armada::class, 'armada_id');
    }

    public function driver()
    {
        return $this->belongsTo(user::class, 'driver_id');
    }
}
